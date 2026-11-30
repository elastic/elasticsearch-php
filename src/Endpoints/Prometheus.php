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

declare(strict_types=1);

namespace Elastic\Elasticsearch\Endpoints;

use Elastic\Elasticsearch\Exception\ClientResponseException;
use Elastic\Elasticsearch\Exception\MissingParameterException;
use Elastic\Elasticsearch\Exception\ServerResponseException;
use Elastic\Elasticsearch\Response\Elasticsearch;
use Elastic\Transport\Exception\NoNodeAvailableException;
use Http\Promise\Promise;

/**
 * @generated This file is generated, please do not edit
 */
class Prometheus extends AbstractEndpoint
{
	/**
	 * Get Prometheus label values
	 *
	 * @link https://www.elastic.co/docs/reference/query-languages/promql/promql-http-api#promql-http-api-label-values
	 * @group serverless
	 * @internal This API is EXPERIMENTAL and may be changed or removed completely in a future release
	 *
	 * @param array{
	 *     name: string, // (REQUIRED) The label name
	 *     index?: string, // An index expression that restricts which indices are considered. Defaults to `metrics-*`
	 *     match[]?: string, // Repeated series selectors, for example `up{job="prometheus"}`. If you omit all of them, every series in the time range is considered.
	 *     start?: string, // The start of the time range, as an RFC 3339 timestamp or Unix time in seconds. Defaults to 24 hours before `end`.
	 *     end?: string, // The end of the time range, as an RFC 3339 timestamp or Unix time in seconds. Defaults to the current time.
	 *     limit?: int, // The maximum number of label values to return. `0` means no limit from the request.
	 *     pretty?: bool, // Pretty format the returned JSON response. (DEFAULT: false)
	 *     human?: bool, // Return human readable values for statistics. (DEFAULT: true)
	 *     error_trace?: bool, // Include the stack trace of returned errors. (DEFAULT: false)
	 *     source?: string, // The URL-encoded request definition. Useful for libraries that do not accept a request body for non-POST requests.
	 *     filter_path?: string|array<string>, // A comma-separated list of filters used to reduce the response.
	 * } $params
	 *
	 * @throws MissingParameterException if a required parameter is missing
	 * @throws NoNodeAvailableException if all the hosts are offline
	 * @throws ClientResponseException if the status code of response is 4xx
	 * @throws ServerResponseException if the status code of response is 5xx
	 *
	 * @return Elasticsearch|Promise
	 */
	public function labelValues(?array $params = null)
	{
		$params = $params ?? [];
		$this->checkRequiredParameters(['name'], $params);
		if (isset($params['index'])) {
			$url = '/_prometheus/' . $this->encode($params['index']) . '/api/v1/label/' . $this->encode($params['name']) . '/values';
			$method = 'GET';
		} else {
			$url = '/_prometheus/api/v1/label/' . $this->encode($params['name']) . '/values';
			$method = 'GET';
		}
		$url = $this->addQueryString($url, $params, ['match[]','start','end','limit','pretty','human','error_trace','source','filter_path']);
		$headers = [
			'Accept' => 'application/json',
		];
		$request = $this->createRequest($method, $url, $headers, $params['body'] ?? null);
		$request = $this->addOtelAttributes($params, ['name', 'index'], $request, 'prometheus.label_values');
		return $this->client->sendRequest($request);
	}


	/**
	 * Get Prometheus label names
	 *
	 * @link https://www.elastic.co/docs/reference/query-languages/promql/promql-http-api#promql-http-api-labels
	 * @group serverless
	 * @internal This API is EXPERIMENTAL and may be changed or removed completely in a future release
	 *
	 * @param array{
	 *     index?: string, // An index expression that restricts which indices are considered. Defaults to `metrics-*`
	 *     match[]?: string, // Repeated series selectors, for example `up{job="prometheus"}`. If you omit all of them, every series in the time range is considered.
	 *     start?: string, // The start of the time range, as an RFC 3339 timestamp or Unix time in seconds. Defaults to 24 hours before `end`.
	 *     end?: string, // The end of the time range, as an RFC 3339 timestamp or Unix time in seconds. Defaults to the current time.
	 *     limit?: int, // The maximum number of label names to return. `0` means no limit from the request.
	 *     pretty?: bool, // Pretty format the returned JSON response. (DEFAULT: false)
	 *     human?: bool, // Return human readable values for statistics. (DEFAULT: true)
	 *     error_trace?: bool, // Include the stack trace of returned errors. (DEFAULT: false)
	 *     source?: string, // The URL-encoded request definition. Useful for libraries that do not accept a request body for non-POST requests.
	 *     filter_path?: string|array<string>, // A comma-separated list of filters used to reduce the response.
	 * } $params
	 *
	 * @throws NoNodeAvailableException if all the hosts are offline
	 * @throws ClientResponseException if the status code of response is 4xx
	 * @throws ServerResponseException if the status code of response is 5xx
	 *
	 * @return Elasticsearch|Promise
	 */
	public function labels(?array $params = null)
	{
		$params = $params ?? [];
		if (isset($params['index'])) {
			$url = '/_prometheus/' . $this->encode($params['index']) . '/api/v1/labels';
			$method = 'GET';
		} else {
			$url = '/_prometheus/api/v1/labels';
			$method = 'GET';
		}
		$url = $this->addQueryString($url, $params, ['match[]','start','end','limit','pretty','human','error_trace','source','filter_path']);
		$headers = [
			'Accept' => 'application/json',
			'Content-Type' => 'application/x-www-form-urlencoded',
		];
		$request = $this->createRequest($method, $url, $headers, $params['body'] ?? null);
		$request = $this->addOtelAttributes($params, ['index'], $request, 'prometheus.labels');
		return $this->client->sendRequest($request);
	}


	/**
	 * Get Prometheus metric metadata
	 *
	 * @link https://www.elastic.co/docs/reference/query-languages/promql/promql-http-api#promql-http-api-metadata-endpoint
	 * @group serverless
	 * @internal This API is EXPERIMENTAL and may be changed or removed completely in a future release
	 *
	 * @param array{
	 *     index?: string, // An index expression that restricts which indices are considered. Defaults to `metrics-*`
	 *     metric?: string, // Restricts the response to one metric name.
	 *     limit?: int, // The maximum number of distinct metrics to return. `0` means no limit from the request.
	 *     limit_per_metric?: int, // The maximum number of metadata entries to return for each metric. `0` means no limit from the request.
	 *     pretty?: bool, // Pretty format the returned JSON response. (DEFAULT: false)
	 *     human?: bool, // Return human readable values for statistics. (DEFAULT: true)
	 *     error_trace?: bool, // Include the stack trace of returned errors. (DEFAULT: false)
	 *     source?: string, // The URL-encoded request definition. Useful for libraries that do not accept a request body for non-POST requests.
	 *     filter_path?: string|array<string>, // A comma-separated list of filters used to reduce the response.
	 * } $params
	 *
	 * @throws NoNodeAvailableException if all the hosts are offline
	 * @throws ClientResponseException if the status code of response is 4xx
	 * @throws ServerResponseException if the status code of response is 5xx
	 *
	 * @return Elasticsearch|Promise
	 */
	public function metadata(?array $params = null)
	{
		$params = $params ?? [];
		if (isset($params['index'])) {
			$url = '/_prometheus/' . $this->encode($params['index']) . '/api/v1/metadata';
			$method = 'GET';
		} else {
			$url = '/_prometheus/api/v1/metadata';
			$method = 'GET';
		}
		$url = $this->addQueryString($url, $params, ['metric','limit','limit_per_metric','pretty','human','error_trace','source','filter_path']);
		$headers = [
			'Accept' => 'application/json',
		];
		$request = $this->createRequest($method, $url, $headers, $params['body'] ?? null);
		$request = $this->addOtelAttributes($params, ['index'], $request, 'prometheus.metadata');
		return $this->client->sendRequest($request);
	}


	/**
	 * Run a PromQL instant query
	 *
	 * @link https://www.elastic.co/docs/reference/query-languages/promql/promql-http-api#promql-http-api-query-instant
	 * @group serverless
	 * @internal This API is EXPERIMENTAL and may be changed or removed completely in a future release
	 *
	 * @param array{
	 *     index?: string, // An index expression that restricts which indices are considered. Defaults to `metrics-*`
	 *     query?: string, // The PromQL expression to evaluate.
	 *     time?: string, // The evaluation instant, as an RFC 3339 timestamp or Unix time in seconds. Defaults to the current time.
	 *     limit?: int, // The maximum number of series to return. `0` means no limit from the request.
	 *     timeout?: string, // The evaluation timeout, as a number of seconds or a duration such as `30s`. It must be positive and is capped by the `xpack.prometheus.query.timeout` cluster setting.
	 *     pretty?: bool, // Pretty format the returned JSON response. (DEFAULT: false)
	 *     human?: bool, // Return human readable values for statistics. (DEFAULT: true)
	 *     error_trace?: bool, // Include the stack trace of returned errors. (DEFAULT: false)
	 *     source?: string, // The URL-encoded request definition. Useful for libraries that do not accept a request body for non-POST requests.
	 *     filter_path?: string|array<string>, // A comma-separated list of filters used to reduce the response.
	 * } $params
	 *
	 * @throws NoNodeAvailableException if all the hosts are offline
	 * @throws ClientResponseException if the status code of response is 4xx
	 * @throws ServerResponseException if the status code of response is 5xx
	 *
	 * @return Elasticsearch|Promise
	 */
	public function query(?array $params = null)
	{
		$params = $params ?? [];
		$this->checkRequiredParameters(['query'], $params);
		if (isset($params['index'])) {
			$url = '/_prometheus/' . $this->encode($params['index']) . '/api/v1/query';
			$method = 'GET';
		} else {
			$url = '/_prometheus/api/v1/query';
			$method = 'GET';
		}
		$url = $this->addQueryString($url, $params, ['query','time','limit','timeout','pretty','human','error_trace','source','filter_path']);
		$headers = [
			'Accept' => 'application/json',
			'Content-Type' => 'application/x-www-form-urlencoded',
		];
		$request = $this->createRequest($method, $url, $headers, $params['body'] ?? null);
		$request = $this->addOtelAttributes($params, ['index'], $request, 'prometheus.query');
		return $this->client->sendRequest($request);
	}


	/**
	 * Query Prometheus exemplars
	 *
	 * @link https://www.elastic.co/docs/reference/query-languages/promql/promql-http-api#promql-http-api-query-exemplars
	 * @group serverless
	 * @internal This API is EXPERIMENTAL and may be changed or removed completely in a future release
	 *
	 * @param array{
	 *     index?: string, // An index expression that restricts which indices are considered. Defaults to `metrics-*`
	 *     query?: string, // The PromQL expression that selects the series.
	 *     start?: string, // The start of the range, as an RFC 3339 timestamp or Unix time in seconds.
	 *     end?: string, // The end of the range, as an RFC 3339 timestamp or Unix time in seconds.
	 *     timeout?: string, // The evaluation timeout, as a number of seconds or a duration such as `30s`. It must be positive and is capped by the `xpack.prometheus.query.timeout` cluster setting.
	 *     pretty?: bool, // Pretty format the returned JSON response. (DEFAULT: false)
	 *     human?: bool, // Return human readable values for statistics. (DEFAULT: true)
	 *     error_trace?: bool, // Include the stack trace of returned errors. (DEFAULT: false)
	 *     source?: string, // The URL-encoded request definition. Useful for libraries that do not accept a request body for non-POST requests.
	 *     filter_path?: string|array<string>, // A comma-separated list of filters used to reduce the response.
	 * } $params
	 *
	 * @throws NoNodeAvailableException if all the hosts are offline
	 * @throws ClientResponseException if the status code of response is 4xx
	 * @throws ServerResponseException if the status code of response is 5xx
	 *
	 * @return Elasticsearch|Promise
	 */
	public function queryExemplars(?array $params = null)
	{
		$params = $params ?? [];
		$this->checkRequiredParameters(['query','start','end'], $params);
		if (isset($params['index'])) {
			$url = '/_prometheus/' . $this->encode($params['index']) . '/api/v1/query_exemplars';
			$method = 'GET';
		} else {
			$url = '/_prometheus/api/v1/query_exemplars';
			$method = 'GET';
		}
		$url = $this->addQueryString($url, $params, ['query','start','end','timeout','pretty','human','error_trace','source','filter_path']);
		$headers = [
			'Accept' => 'application/json',
			'Content-Type' => 'application/x-www-form-urlencoded',
		];
		$request = $this->createRequest($method, $url, $headers, $params['body'] ?? null);
		$request = $this->addOtelAttributes($params, ['index'], $request, 'prometheus.query_exemplars');
		return $this->client->sendRequest($request);
	}


	/**
	 * Run a PromQL range query
	 *
	 * @link https://www.elastic.co/docs/reference/query-languages/promql/promql-http-api#promql-http-api-query-range
	 * @group serverless
	 * @internal This API is EXPERIMENTAL and may be changed or removed completely in a future release
	 *
	 * @param array{
	 *     index?: string, // An index expression that restricts which indices are considered. Defaults to `metrics-*`
	 *     query?: string, // The PromQL expression to evaluate.
	 *     start?: string, // The start of the range, as an RFC 3339 timestamp or Unix time in seconds.
	 *     end?: string, // The end of the range, as an RFC 3339 timestamp or Unix time in seconds.
	 *     step?: string, // The resolution between samples, as a number of seconds or a duration such as `30s` or `1h30m`.
	 *     limit?: int, // The maximum number of series to return. `0` means no limit from the request.
	 *     timeout?: string, // The evaluation timeout, as a number of seconds or a duration such as `30s`. It must be positive and is capped by the `xpack.prometheus.query.timeout` cluster setting.
	 *     pretty?: bool, // Pretty format the returned JSON response. (DEFAULT: false)
	 *     human?: bool, // Return human readable values for statistics. (DEFAULT: true)
	 *     error_trace?: bool, // Include the stack trace of returned errors. (DEFAULT: false)
	 *     source?: string, // The URL-encoded request definition. Useful for libraries that do not accept a request body for non-POST requests.
	 *     filter_path?: string|array<string>, // A comma-separated list of filters used to reduce the response.
	 * } $params
	 *
	 * @throws NoNodeAvailableException if all the hosts are offline
	 * @throws ClientResponseException if the status code of response is 4xx
	 * @throws ServerResponseException if the status code of response is 5xx
	 *
	 * @return Elasticsearch|Promise
	 */
	public function queryRange(?array $params = null)
	{
		$params = $params ?? [];
		$this->checkRequiredParameters(['query','start','end','step'], $params);
		if (isset($params['index'])) {
			$url = '/_prometheus/' . $this->encode($params['index']) . '/api/v1/query_range';
			$method = 'GET';
		} else {
			$url = '/_prometheus/api/v1/query_range';
			$method = 'GET';
		}
		$url = $this->addQueryString($url, $params, ['query','start','end','step','limit','timeout','pretty','human','error_trace','source','filter_path']);
		$headers = [
			'Accept' => 'application/json',
			'Content-Type' => 'application/x-www-form-urlencoded',
		];
		$request = $this->createRequest($method, $url, $headers, $params['body'] ?? null);
		$request = $this->addOtelAttributes($params, ['index'], $request, 'prometheus.query_range');
		return $this->client->sendRequest($request);
	}


	/**
	 * Ingest Prometheus remote write data
	 *
	 * @link https://www.elastic.co/docs/manage-data/data-store/data-streams/tsds-ingest-prometheus-remote-write
	 * @group serverless
	 * @internal This API is EXPERIMENTAL and may be changed or removed completely in a future release
	 *
	 * @param array{
	 *     dataset?: string, // The data stream dataset. Defaults to `generic`
	 *     namespace?: string, // The data stream namespace. Defaults to `default`
	 *     pretty?: bool, // Pretty format the returned JSON response. (DEFAULT: false)
	 *     human?: bool, // Return human readable values for statistics. (DEFAULT: true)
	 *     error_trace?: bool, // Include the stack trace of returned errors. (DEFAULT: false)
	 *     source?: string, // The URL-encoded request definition. Useful for libraries that do not accept a request body for non-POST requests.
	 *     filter_path?: string|array<string>, // A comma-separated list of filters used to reduce the response.
	 *     body: string|array<mixed>, // (REQUIRED) A Prometheus remote write 1.0 `WriteRequest` protobuf message, usually snappy-compressed. If body is a string must be a valid JSON.
	 * } $params
	 *
	 * @throws NoNodeAvailableException if all the hosts are offline
	 * @throws ClientResponseException if the status code of response is 4xx
	 * @throws ServerResponseException if the status code of response is 5xx
	 *
	 * @return Elasticsearch|Promise
	 */
	public function remoteWrite(?array $params = null)
	{
		$params = $params ?? [];
		$this->checkRequiredParameters(['body'], $params);
		if (isset($params['dataset']) && isset($params['namespace'])) {
			$url = '/_prometheus/metrics/' . $this->encode($params['dataset']) . '/' . $this->encode($params['namespace']) . '/api/v1/write';
			$method = 'POST';
		} elseif (isset($params['dataset'])) {
			$url = '/_prometheus/metrics/' . $this->encode($params['dataset']) . '/api/v1/write';
			$method = 'POST';
		} else {
			$url = '/_prometheus/api/v1/write';
			$method = 'POST';
		}
		$url = $this->addQueryString($url, $params, ['pretty','human','error_trace','source','filter_path']);
		$headers = [
			'Accept' => 'text/plain',
			'Content-Type' => 'application/x-protobuf',
		];
		$request = $this->createRequest($method, $url, $headers, $params['body'] ?? null);
		$request = $this->addOtelAttributes($params, ['dataset', 'namespace'], $request, 'prometheus.remote_write');
		return $this->client->sendRequest($request);
	}


	/**
	 * Find Prometheus series
	 *
	 * @link https://www.elastic.co/docs/reference/query-languages/promql/promql-http-api#promql-http-api-series
	 * @group serverless
	 * @internal This API is EXPERIMENTAL and may be changed or removed completely in a future release
	 *
	 * @param array{
	 *     index?: string, // An index expression that restricts which indices are considered. Defaults to `metrics-*`
	 *     match[]?: string, // Repeated series selectors, for example `up{job="prometheus"}`. At least one is required.
	 *     start?: string, // The start of the time range, as an RFC 3339 timestamp or Unix time in seconds. Defaults to 24 hours before `end`.
	 *     end?: string, // The end of the time range, as an RFC 3339 timestamp or Unix time in seconds. Defaults to the current time.
	 *     limit?: int, // The maximum number of series to return. `0` means no limit from the request.
	 *     pretty?: bool, // Pretty format the returned JSON response. (DEFAULT: false)
	 *     human?: bool, // Return human readable values for statistics. (DEFAULT: true)
	 *     error_trace?: bool, // Include the stack trace of returned errors. (DEFAULT: false)
	 *     source?: string, // The URL-encoded request definition. Useful for libraries that do not accept a request body for non-POST requests.
	 *     filter_path?: string|array<string>, // A comma-separated list of filters used to reduce the response.
	 * } $params
	 *
	 * @throws NoNodeAvailableException if all the hosts are offline
	 * @throws ClientResponseException if the status code of response is 4xx
	 * @throws ServerResponseException if the status code of response is 5xx
	 *
	 * @return Elasticsearch|Promise
	 */
	public function series(?array $params = null)
	{
		$params = $params ?? [];
		$this->checkRequiredParameters(['match[]'], $params);
		if (isset($params['index'])) {
			$url = '/_prometheus/' . $this->encode($params['index']) . '/api/v1/series';
			$method = 'GET';
		} else {
			$url = '/_prometheus/api/v1/series';
			$method = 'GET';
		}
		$url = $this->addQueryString($url, $params, ['match[]','start','end','limit','pretty','human','error_trace','source','filter_path']);
		$headers = [
			'Accept' => 'application/json',
			'Content-Type' => 'application/x-www-form-urlencoded',
		];
		$request = $this->createRequest($method, $url, $headers, $params['body'] ?? null);
		$request = $this->addOtelAttributes($params, ['index'], $request, 'prometheus.series');
		return $this->client->sendRequest($request);
	}


	/**
	 * Get Prometheus build information
	 *
	 * @link https://www.elastic.co/docs/reference/query-languages/promql/promql-http-api#promql-http-api-buildinfo
	 * @group serverless
	 * @internal This API is EXPERIMENTAL and may be changed or removed completely in a future release
	 *
	 * @param array{
	 *     index?: string, // Accepted for consistency with the other endpoints. The response does not depend on it
	 *     pretty?: bool, // Pretty format the returned JSON response. (DEFAULT: false)
	 *     human?: bool, // Return human readable values for statistics. (DEFAULT: true)
	 *     error_trace?: bool, // Include the stack trace of returned errors. (DEFAULT: false)
	 *     source?: string, // The URL-encoded request definition. Useful for libraries that do not accept a request body for non-POST requests.
	 *     filter_path?: string|array<string>, // A comma-separated list of filters used to reduce the response.
	 * } $params
	 *
	 * @throws NoNodeAvailableException if all the hosts are offline
	 * @throws ClientResponseException if the status code of response is 4xx
	 * @throws ServerResponseException if the status code of response is 5xx
	 *
	 * @return Elasticsearch|Promise
	 */
	public function statusBuildinfo(?array $params = null)
	{
		$params = $params ?? [];
		if (isset($params['index'])) {
			$url = '/_prometheus/' . $this->encode($params['index']) . '/api/v1/status/buildinfo';
			$method = 'GET';
		} else {
			$url = '/_prometheus/api/v1/status/buildinfo';
			$method = 'GET';
		}
		$url = $this->addQueryString($url, $params, ['pretty','human','error_trace','source','filter_path']);
		$headers = [
			'Accept' => 'application/json',
		];
		$request = $this->createRequest($method, $url, $headers, $params['body'] ?? null);
		$request = $this->addOtelAttributes($params, ['index'], $request, 'prometheus.status_buildinfo');
		return $this->client->sendRequest($request);
	}
}
