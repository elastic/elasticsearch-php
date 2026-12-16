<?php
/**
 * Elasticsearch PHP Client
 *
 * @link      https://github.com/elastic/elasticsearch-php
 * @copyright Copyright (c) Elasticsearch B.V (https://www.elastic.co)
 * @license   https://opensource.org/licenses/MIT MIT License
 *
 * Licensed to Elasticsearch B.V under one or more agreements.
 * Elasticsearch B.V licenses this file to you under the MIT License.
 * See the LICENSE file in the project root for more information.
 */
declare(strict_types = 1);

namespace Elastic\Elasticsearch\Tests\Traits;

use Elastic\Elasticsearch\Client;
use Elastic\Elasticsearch\ClientInterface;
use Elastic\Elasticsearch\Exception\ContentTypeException;
use Elastic\Elasticsearch\Exception\InvalidArgumentException;
use Elastic\Elasticsearch\Exception\MissingParameterException;
use Elastic\Elasticsearch\Traits\EndpointTrait;
use Elastic\Transport\TransportBuilder;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

class EndpointTraitTest extends TestCase
{
    protected ClientInterface $client;

    use EndpointTrait;

    public static function getQueryStrings(): array
    {
        return [
            ['http://localhost:9200', ['refresh' => true], ['refresh'], 'http://localhost:9200?refresh=true'],
            ['http://localhost:9200', ['refresh' => 'true'], ['refresh'], 'http://localhost:9200?refresh=true'],
            ['http://localhost', ['refresh' => 'true'], ['refresh', 'pretty'], 'http://localhost?refresh=true'],
            ['http://localhost', ['body' => [], 'foo' => 'bar'], ['refresh'], 'http://localhost']
        ];
    }

    /**
     * @dataProvider getQueryStrings
     */
    public function testAddQueryString(string $url, array $params, array $keys, string $expected)
    {
        $result = $this->addQueryString($url, $params, $keys);
        $this->assertEquals($expected, $result);
    }

    public static function getInvalidPathValues(): array
    {
        return [['.'], ['..'], [''], [['..']]];
    }

    /**
     * @dataProvider getInvalidPathValues
     */
    public function testEncodeRejectsPathCollapsingValues($value)
    {
        $this->expectException(InvalidArgumentException::class);
        $this->encode($value);
    }

    public function testEncodeAllowsValuesContainingDots()
    {
        $this->assertEquals('my.doc.id', $this->encode('my.doc.id'));
        $this->assertEquals('...', $this->encode('...'));
    }

    public static function getBodySerialized(): array
    {
        return [
            [[ 'foo' => 'bar'], 'application/json', '{"foo":"bar"}'],
            [[[ 'foo' => 'bar'], ['bar' => 'baz']], 'application/x-ndjson', "{\"foo\":\"bar\"}\n{\"bar\":\"baz\"}\n"]
        ];
    }

    /**
     * @dataProvider getBodySerialized
     */
    public function testBodySerialize(array $body, string $contentType, string $expected)
    {
        $result = $this->bodySerialize($body, $contentType);
        $this->assertEquals($expected, $result);
    }

    public function testBodySerializeUnknownContentTypeThrowsException()
    {
        $this->expectException(ContentTypeException::class);
        $this->bodySerialize(['foo' => 'bar'], 'Unknown-content-type');
    }

    public static function getCompatibilityHeaders()
    {
        return [
            [['Content-Type' => 'application/json'], ['Content-Type' => sprintf(Client::API_COMPATIBILITY_HEADER, 'application', 'json')]],
            [['Accept' => 'application/json'], ['Accept' => sprintf(Client::API_COMPATIBILITY_HEADER, 'application', 'json')]],
            [['Content-Type' => 'application/x-ndjson'], ['Content-Type' => sprintf(Client::API_COMPATIBILITY_HEADER, 'application', 'x-ndjson')]],
            [['Accept' => 'application/x-ndjson'], ['Accept' => sprintf(Client::API_COMPATIBILITY_HEADER, 'application', 'x-ndjson')]],
            [['Content-Type' => 'application/text'], ['Content-Type' => sprintf(Client::API_COMPATIBILITY_HEADER, 'application', 'text')]],
            [['Accept' => 'text/plain'], ['Accept' => sprintf(Client::API_COMPATIBILITY_HEADER, 'text', 'plain')]],
            // Multiple values
            [[
                'Accept' => 'text/plain,application/json'
            ], [
                'Accept' => sprintf(
                    "%s,%s", 
                    sprintf(Client::API_COMPATIBILITY_HEADER, 'text', 'plain'), 
                    sprintf(Client::API_COMPATIBILITY_HEADER, 'application', 'json')
                )
            ]],
        ];
    }

    /**
     * @dataProvider getCompatibilityHeaders
     */
    public function testBuildCompatibilityHeaders(array $input, array $expected)
    {
        $this->assertEquals($expected, $this->buildCompatibilityHeaders($input));
    }

    public static function getRequestParts(): array
    {
        return [
            [ 'GET', 'http://localhost:9200', ['Foo' => 'bar', 'Content-Type' => 'application/json'], []],
            [ 'GET', 'http://localhost', ['Foo' => 'bar', 'Content-Type' => 'application/json'], []],
            [ 'POST', 'http://localhost:9200', ['Content-Type' => 'application/json'], ['foo' => 'bar']],
            [ 'POST', 'http://localhost:9200', ['Content-Type' => 'application/x-ndjson'], [[ 'foo' => 'bar'], ['bar' => 'baz']]],
            // test body as string
            [ 'POST', 'http://localhost', ['Content-Type' => 'application/x-ndjson'], '{"foo":"bar"}']
        ];
    }

    /**
     * @dataProvider getRequestParts
     */
    public function testCreateRequest(string $method, string $url, array $headers, $body)
    {
        $request = $this->createRequest($method, $url, $headers, $body);
        $this->assertEquals($method, $request->getMethod());
        $this->assertEquals($url, (string) $request->getUri());
        $host = parse_url($url, PHP_URL_HOST);
        $port = parse_url($url, PHP_URL_PORT);
        $this->assertEquals(empty($port) ? $host : $host . ':' . $port, $request->getHeader('Host')[0]);
        $headers = $this->buildCompatibilityHeaders($headers);
        foreach ($headers as $name => $value) {
            $header = $request->getHeader($name);
            $this->assertEquals($value, implode(',', $header));
        }
        if (!empty($body)) {
            if (is_array($body)) {
                $this->assertEquals($this->bodySerialize($body, $headers['Content-Type']), (string) $request->getBody());
            } else {
                $this->assertEquals($body, (string) $request->getBody());
            }
        }
    }

    public static function getRequiredParams(): array
    {
        return [
            [['index'], ['index' => '1'], false],
            [['index'], ['foo' => 'bar'], true]
        ];
    }

    /**
     * @dataProvider getRequiredParams
     */
    public function testCheckRequiredParameters(array $required, array $params, bool $exception)
    {
        if (!$exception) {
            $this->assertNull($this->checkRequiredParameters($required, $params));
        } else {
            $this->expectException(MissingParameterException::class);
            $this->checkRequiredParameters($required, $params);
        }
    }

    public function testCreateRequestContainsApiVersionIfServerlessTrue()
    {
        $logger = new NullLogger();
        $httpClient = new MockClient();

        $transport = TransportBuilder::create()
            ->setClient($httpClient)
            ->build();

        $this->client = new Client($transport, $logger);
        $this->client->setServerless(true);

        $request = $this->createRequest('GET', 'localhost:9200', []);

        $this->assertEquals(Client::API_VERSION, $request->getHeader(Client::API_VERSION_HEADER)[0]);
    }

    public function testCreateRequestContainsCompatibilityModeIfServerlessFalse()
    {
        $logger = new NullLogger();
        $httpClient = new MockClient();

        $transport = TransportBuilder::create()
            ->setClient($httpClient)
            ->build();

        $this->client = new Client($transport, $logger);
        $this->client->setServerless(false);

        $request = $this->createRequest('GET', 'localhost:9200', [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json'
        ]);

        $this->assertEquals(sprintf(Client::API_COMPATIBILITY_HEADER, 'application', 'json'), $request->getHeader('Content-Type')[0]);
        $this->assertEquals(sprintf(Client::API_COMPATIBILITY_HEADER, 'application', 'json'), $request->getHeader('Accept')[0]);
    }
}