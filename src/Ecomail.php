<?php

declare(strict_types=1);

/**
 * PHP knihovna pro přístup k API
 *
 * @author Filip Šedivý <mail@filipsedivy.cz>
 * @version 2.0
 */
class Ecomail
{
    public const JSONObject = 'jsono';
    public const JSONArray = 'jsona';
    public const PlainText = 'plaintext';


    /** @var string $key Klíč API */
    private string $key;

    /** @var string $server Server API */
    private string $server;

    /** @var string $response Návratový typ */
    private string $response;

    /** @var array $query Query parametry pro všechna API volání */
    private array $query;


    /**
     * Konstruktor
     *
     * @param string $key Klíč API
     * @param string $response Návratový typ
     * @param string $server Server API
     * @param array $query Query parametry pro všechna API volání
     */
    final public function __construct(
        string $key,
        string $response = self::JSONArray,
        string $server = 'https://api2.ecomailapp.cz',
        array $query = []
    ) {
        $this->key = $key;
        $this->server = $server;
        $this->response = $response;
        $this->query = $query;
    }


    // === Modifiers ===

    /**
     * Vytvoří novou instanci služby pro volání API se zadaným query parametrem.
     *
     * @param string $key Název query parametru
     * @param string|int|null $value Hodnota query parametru, pro smazání parametru zadejte `null`
     */
    public function withQuery(string $key, string|int|null $value): static
    {
        $params = $this->query;

        if ($value === null) {
            unset($params[$key]);
        } else {
            $params[$key] = $value;
        }
        return new static($this->key, $this->response, $this->server, $params);
    }


    /**
     * Vytvoří novou instanci služby pro čtení příslušné stránky z API
     *
     * @param int $page Číslo stránky
     */
    public function page(int $page): static
    {
        return $this->withQuery('page', $page);
    }


    // === Lists ===

    /**
     * Práce se seznamy kontaktů a s přihlášenými odběrateli
     */
    public function getListsCollection(): array|stdClass|string
    {
        return $this->get('lists');
    }


    /**
     * Vložení nového seznamu kontaktů
     *
     * @param array $data Data
     */
    public function addListCollection(array $data): array|stdClass|string
    {
        return $this->post('lists', $data);
    }


    /**
     * @param string|int $list_id ID listu
     */
    public function showList(string|int $list_id): array|stdClass|string
    {
        $url = $this->joinString('lists/', $list_id);
        return $this->get($url);
    }


    /**
     * @param string|int $list_id ID listu
     * @param array $data Data
     */
    public function updateList(string|int $list_id, array $data): array|stdClass|string
    {
        $url = $this->joinString('lists/', $list_id);
        return $this->put($url, $data);
    }


    /**
     * @param string|int $list_id ID listu
     */
    public function getSubscribers(string|int $list_id): array|stdClass|string
    {
        $url = $this->joinString('lists/', $list_id, '/subscribers');
        return $this->get($url);
    }


    /**
     * @param string|int $list_id ID listu
     * @param string $email Email
     */
    public function getSubscriber(string|int $list_id, string $email): array|stdClass|string
    {
        $url = $this->joinString('lists/', $list_id, '/subscriber/', $email);
        return $this->get($url);
    }


    /**
     * @param string $email Email
     */
    public function getSubscriberList(string $email): array|stdClass|string
    {
        $url = $this->joinString('subscribers/', $email);
        return $this->get($url);
    }


    /**
     * @param string|int $list_id ID listu
     * @param array $data Data
     */
    public function addSubscriber(string|int $list_id, array $data): array|stdClass|string
    {
        $url = $this->joinString('lists/', $list_id, '/subscribe');
        return $this->post($url, $data);
    }


    /**
     * @param string|int $list_id ID listu
     * @param array $data
     */
    public function removeSubscriber(string|int $list_id, array $data): array|stdClass|string
    {
        $url = $this->joinString('lists/', $list_id, '/unsubscribe');
        return $this->delete($url, $data);
    }


    /**
     * @param string|int $list_id ID listu
     * @param array $data Data
     */
    public function updateSubscriber(string|int $list_id, array $data): array|stdClass|string
    {
        $url = $this->joinString('lists/', $list_id, '/update-subscriber');
        return $this->put($url, $data);
    }


    /**
     * @param string|int $list_id ID listu
     * @param array $data Data
     */
    public function addSubscriberBulk(string|int $list_id, array $data): array|stdClass|string
    {
        $url = $this->joinString('lists/', $list_id, '/subscribe-bulk');
        return $this->post($url, $data);
    }


    // === Subscribers ===

    /**
     * Remove subscriber from DB (all lists).
     *
     * @param string $email Email
     */
    public function deleteSubscriber(string $email): array|stdClass|string
    {
        $url = $this->joinString('subscribers/', $email, '/delete');
        return $this->delete($url);
    }


    /**
     * Get subscriber information by email (global)
     *
     * @param string $email Email of the subscriber
     */
    public function getSubscriberByEmail(string $email): array|stdClass|string
    {
        $url = $this->joinString('subscribers/', $email);
        return $this->get($url);
    }

    // === Campaigns ===

    /**
     * @param string|null $filters Filtr
     */
    public function listCampaigns(?string $filters = null): array|stdClass|string
    {
        $url = $this->joinString('campaigns');

        $query = [];
        if (!is_null($filters)) {
            $query = ['filters' => $filters];
        }

        return $this->get($url, $query);
    }


    /**
     * @param array $data Data
     */
    public function addCampaign(array $data): array|stdClass|string
    {
        $url = $this->joinString('campaigns');
        return $this->post($url, $data);
    }


    /**
     * @param int $campaign_id ID kampaně
     * @param array $data Data
     */
    public function updateCampaign(int $campaign_id, array $data): array|stdClass|string
    {
        $url = $this->joinString('campaigns/', $campaign_id);
        return $this->put($url, $data);
    }


    /**
     * Toto volání okamžitě zařadí danou kampaň do fronty k odeslání.
     * Tuto akci již nelze vrátit zpět.
     *
     * @param int $campaign_id ID kampaně
     */
    public function sendCampaign(int $campaign_id): array|stdClass|string
    {
        $url = $this->joinString('campaign/', $campaign_id, '/send');
        return $this->get($url);
    }


    /**
     * Získejte statistiku odeslané kampaně.
     *
     * @param int $campaign_id ID kampaně
     */
    public function getCampaignStats(int $campaign_id): array|stdClass|string
    {
        $url = $this->joinString('campaigns/', $campaign_id, '/stats');
        return $this->get($url);
    }

    /**
     * Get detailed campaign statistics by campaign ID and optional query parameters.
     *
     * @param int $campaignId Campaign ID number
     * @param array $queryParams Optional query parameters
     */
    public function getCampaignStatsDetail(int $campaignId, array $queryParams = []): array|stdClass|string
    {
        $url = $this->joinString('campaigns/', $campaignId, '/stats-detail');
        return $this->get($url, $queryParams);
    }


    // === Automation ===

    public function listAutomations(): array|stdClass|string
    {
        $url = $this->joinString('pipelines');
        return $this->get($url);
    }


    /**
     * @param string|int $automation_id ID automatizace
     * @param array $data Data
     */
    public function triggerAutomation(string|int $automation_id, array $data): array|stdClass|string
    {
        $url = $this->joinString('pipelines/', $automation_id, '/trigger');
        return $this->post($url, $data);
    }


    /**
     * Get statistics for an automation pipeline by its ID.
     *
     * @param string|int $pipelineId ID of the automation pipeline
     */
    public function getPipelineStats(string|int $pipelineId): array|stdClass|string
    {
        $url = $this->joinString('pipelines/', $pipelineId, '/stats');
        return $this->get($url);
    }


    /**
     * Get detailed statistics for an automation pipeline by its ID and optional query parameters.
     *
     * @param string|int $pipelineId ID of the automation pipeline
     * @param array $queryParams Optional query parameters
     */
    public function getPipelineStatsDetail(string|int $pipelineId, array $queryParams = []): array|stdClass|string
    {
        $url = $this->joinString('pipelines/', $pipelineId, '/stats-detail');
        return $this->get($url, $queryParams);
    }


    // === Templates ===

    /**
     * @param array $data Data
     */
    public function createTemplate(array $data): array|stdClass|string
    {
        $url = $this->joinString('template');
        return $this->post($url, $data);
    }


    // === Domains ===

    public function listDomains(): array|stdClass|string
    {
        $url = $this->joinString('domains');
        return $this->get($url);
    }


    /**
     * @param array $data Data
     */
    public function createDomain(array $data): array|stdClass|string
    {
        $url = $this->joinString('domains');
        return $this->post($url, $data);
    }


    /**
     * @param int $id ID domény
     */
    public function deleteDomain(int $id): array|stdClass|string
    {
        $url = $this->joinString('domains/', $id);
        return $this->delete($url);
    }


    // ===  Transakční e-maily ===

    /**
     * @param array $data Data
     */
    public function sendTransactionalEmail(array $data): array|stdClass|string
    {
        $url = $this->joinString('transactional/send-message');
        return $this->post($url, $data);
    }


    /**
     * @param array $data Data
     */
    public function sendTransactionalTemplate(array $data): array|stdClass|string
    {
        $url = $this->joinString('transactional/send-template');
        return $this->post($url, $data);
    }


    /**
     * Get statistics for transactional emails.
     */
    public function getTransactionalStats(): array|stdClass|string
    {
        $url = $this->joinString('transactional/stats');
        return $this->get($url);
    }


    /**
     * Get statistics for double opt-in (DOI) transactional emails.
     */
    public function getTransactionalStatsDOI(): array|stdClass|string
    {
        $url = $this->joinString('transactional/stats/doi');
        return $this->get($url);
    }


    // === Transactions ===

    /**
     * @param array $data Data
     */
    public function createNewTransaction(array $data): array|stdClass|string
    {
        $url = $this->joinString('tracker/transaction');
        return $this->post($url, $data);
    }


    /**
     * @param array $data Data
     */
    public function createBulkTransactions(array $data): array|stdClass|string
    {
        $url = $this->joinString('tracker/transaction-bulk');
        return $this->post($url, $data);
    }


    /**
     * @param string|int $transaction_id ID transakce
     * @param array $data Data
     */
    public function updateTransaction(string|int $transaction_id, array $data): array|stdClass|string
    {
        $url = $this->joinString('tracker/transaction/', $transaction_id);
        return $this->put($url, $data);
    }


    /**
     * @param string|int $transaction_id ID transakce
     */
    public function deleteTransaction(string|int $transaction_id): array|stdClass|string
    {
        $url = $this->joinString('tracker/transaction/', $transaction_id, '/delete');
        return $this->delete($url);
    }

    /**
     * Delete multiple transactions
     *
     * @param array $data Data
     */
    public function deleteBulkTransactions(array $data): array|stdClass|string
    {
        $url = $this->joinString('tracker/transaction/delete-bulk');
        return $this->delete($url, $data);
    }

    /**
     * @param array $queryParams Optional query parameters
     */
    public function getTransactions(array $queryParams = []): array|stdClass|string
    {
        $url = $this->joinString('tracker/transaction');
        return $this->get($url, $queryParams);
    }

    // === Feeds ===

    /**
     * Refresh a product feed by its ID.
     *
     * @param string|int $feedId ID of the product feed
     */
    public function refreshProductFeed(string|int $feedId): array|stdClass|string
    {
        $url = $this->joinString('feeds/', $feedId, '/refresh');
        return $this->get($url);
    }

    /**
     * Refresh a data feed by its ID.
     *
     * @param string|int $feedId ID of the data feed
     */
    public function refreshDataFeed(string|int $feedId): array|stdClass|string
    {
        $url = $this->joinString('data-feeds/', $feedId, '/refresh');
        return $this->get($url);
    }


    // === Tracker ===

    /**
     * @param array $data Data
     */
    public function addEvent(array $data): array|stdClass|string
    {
        $url = $this->joinString('tracker/events');
        return $this->post($url, $data);
    }

    // === Search ===


    /**
     * Perform a search using the specified query.
     *
     * @param string $query Search query
     */
    public function search(string $query): array|stdClass|string
    {
        $url = $this->joinString('search');
        $data = ['query' => $query];
        return $this->post($url, $data);
    }


    // === Discount coupons ===


    /**
     * Import coupons using the provided data.
     *
     * @param array $data Data for coupon import
     */
    public function importCoupons(array $data): array|stdClass|string
    {
        $url = $this->joinString('coupons/import');
        return $this->post($url, $data);
    }


    /**
     * Delete coupons using the provided data.
     *
     * @param array $data Data for coupon deletion
     */
    public function deleteCoupons(array $data): array|stdClass|string
    {
        $url = $this->joinString('coupons/delete');
        return $this->delete($url, $data);
    }


    /**
     * Spojování textu
     */
    private function joinString(string|int ...$args): string
    {
        return implode('', $args);
    }


    // === cURL ===

    /**
     * Pomocná metoda pro GET
     *
     * @param string $request Požadavek
     * @param array $query Query data dotazu
     */
    private function get(string $request, array $query = []): array|stdClass|string
    {
        return $this->send($request, null, 'get', $query);
    }


    /**
     * Pomocná metoda pro POST
     *
     * @param string $request Požadavek
     * @param array $data Zaslaná data
     * @param array $query Query data dotazu
     */
    private function post(string $request, array $data, array $query = []): array|stdClass|string
    {
        return $this->send($request, $data, 'post', $query);
    }


    /**
     * Pomocná metoda pro PUT
     *
     * @param string $request Požadavek
     * @param array $data Zaslaná data
     * @param array $query Query data dotazu
     */
    private function put(string $request, array $data = [], array $query = []): array|stdClass|string
    {
        return $this->send($request, $data, 'put', $query);
    }


    /**
     * Pomocná metoda pro DELETE
     *
     * @param string $request Požadavek
     * @param array $data
     * @param array $query Query data dotazu
     */
    private function delete(string $request, array $data = [], array $query = []): array|stdClass|string
    {
        return $this->send($request, $data, 'delete', $query);
    }

    /**
     * Odeslání požadavku
     *
     * @param string $request Požadavek
     * @param null|array $data Zaslaná data
     * @param string $method Metoda (GET, POST, DELETE, PUT)
     * @param array $query Query data dotazu
     */
    private function send(string $request, ?array $data, string $method, array $query): array|stdClass|string
    {
        $query += $this->query;
        $urlRequest = $this->server . '/' . $request . '?' . http_build_query($query);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $urlRequest);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, strtoupper($method));

        if (is_array($data)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_THROW_ON_ERROR));
        }

        curl_setopt(
            $ch,
            CURLOPT_HTTPHEADER,
            [
                'key: ' . $this->key,
                'Content-Type: application/json'
            ]
        );

        $raw_output = $output = curl_exec($ch);

        if ($raw_output === false) {
            return [
                'error' => curl_errno($ch),
                'message' => curl_error($ch),
            ];
        }

        // Check HTTP status code
        $http_code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $content_type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        if ($content_type === 'application/json') {
            $output = json_decode($raw_output, null, 512, JSON_THROW_ON_ERROR);
        }
        if ($http_code < 200 || $http_code > 299) {
            return [
                'error' => $http_code,
                'message' => $output,
            ];
        }

        switch ($this->response) {
            case self::JSONArray:
            case self::JSONObject:
                if (is_array(json_decode($raw_output, true))) {
                    $raw_output = json_decode($raw_output, $this->response !== self::JSONObject);
                }
                break;
        }

        return $raw_output;
    }
}
