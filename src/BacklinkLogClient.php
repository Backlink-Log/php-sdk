<?php

namespace BacklinkLog;

use Exception;

class BacklinkLogClient {
    private $baseUrl;

    public function __construct($baseUrl = 'https://api.backlinklog.com/api') {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    private function request($path, $params = []) {
        $url = $this->baseUrl . $path;
        if (!empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json'
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            throw new Exception("cURL Error: " . $error);
        }

        if ($httpCode >= 400) {
            throw new Exception("API request failed with status code " . $httpCode . ": " . $response);
        }

        return json_decode($response, true);
    }

    public function searchDomains($query, $page = null, $perPage = null) {
        $params = ['query' => $query];
        if ($page !== null) $params['page'] = $page;
        if ($perPage !== null) $params['per_page'] = $perPage;
        return $this->request('/domains/search', $params);
    }

    public function getRecentlyAddedDomains($page = null, $perPage = null) {
        $params = [];
        if ($page !== null) $params['page'] = $page;
        if ($perPage !== null) $params['per_page'] = $perPage;
        return $this->request('/domains/recently-added-domains', $params);
    }

    public function getDomainsByCountry($countryCode) {
        return $this->request('/domains/country/' . urlencode($countryCode));
    }

    public function getDomainsByKeyword($keyword) {
        return $this->request('/domains/keyword/' . urlencode($keyword));
    }

    public function getCountries() {
        return $this->request('/countries');
    }

    public function getKeywords() {
        return $this->request('/domains/keywords');
    }

    public function getActiveSponsors() {
        return $this->request('/sponsors/active');
    }
}
