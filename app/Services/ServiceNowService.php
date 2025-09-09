<?php
namespace App\Services;

use App\Models\Ticket;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Exception\ClientException;
use Illuminate\Support\Facades\Log;

class ServiceNowService
{
    private $client;
    private $baseUrl;
    private $username;
    private $password;
    
    public function __construct()
    {
        $this->baseUrl = rtrim(config('services.servicenow.instance'), '/');
        $this->username = config('services.servicenow.username');
        $this->password = config('services.servicenow.password');
        
        if (strpos($this->password, '%') !== false) {
            $this->password = urldecode($this->password);
        }    
        
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => 30,
            'verify' => false,
            'auth' => [$this->username, $this->password, 'basic'],
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
                'User-Agent' => 'Laravel-ServiceNow/1.0'
            ]
        ]);
    }
    
    public function testConnection()
    {
        try {
            $response = $this->client->get('/api/now/table/incident', [
                'query' => ['sysparm_limit' => 1]
            ]);
            
            return $response->getStatusCode() === 200;
        } catch (GuzzleException $e) {
            return false;
        }
    }
    
    public function syncTicket(Ticket $ticket)
    {
        try {
            if ($ticket->external_id) {
                return $this->updateIncident($ticket);
            } else {
                return $this->createIncident($ticket);
            }
        } catch (ClientException $e) {
            $statusCode = $e->getResponse()->getStatusCode();
            $responseBody = $e->getResponse()->getBody()->getContents();
           
            $ticket->update([
                'sync_status' => 'failed',
                'sync_errors' => [
                    'message' => $e->getMessage(),
                    'status_code' => $statusCode,
                    'response' => $responseBody
                ]
            ]);
            
            return false;
        } catch (GuzzleException $e) {
            
            $ticket->update([
                'sync_status' => 'failed',
                'sync_errors' => ['message' => $e->getMessage()]
            ]);
            
            return false;
        }
    }
    
    private function createIncident(Ticket $ticket)
    {
        $payload = [
            'short_description' => $ticket->title,
            'description' => $ticket->description,
            'state' => $this->mapStatusToServiceNow($ticket->status),
            'caller_id' => 'admin',
            'category' => 'Software',
            'subcategory' => 'Application'
        ];

        $response = $this->client->post('/api/now/table/incident', [
            'json' => $payload
        ]);
        
        $data = json_decode($response->getBody(), true);
        
        if (isset($data['result']['sys_id'])) {
            $ticket->update([
                'external_id' => $data['result']['sys_id'],
                'sync_status' => 'synced',
                'synced_at' => now(),
                'sync_errors' => null
            ]);
            
            return true;
        }
        
        return false;
    }
    
    private function updateIncident(Ticket $ticket)
    {
        $response = $this->client->put("/api/now/table/incident/{$ticket->external_id}", [
            'json' => [
                'short_description' => $ticket->title,
                'description' => $ticket->description,
                'state' => $this->mapStatusToServiceNow($ticket->status)
            ]
        ]);
        
        if ($response->getStatusCode() === 200) {
            $ticket->update([
                'sync_status' => 'synced',
                'synced_at' => now(),
                'sync_errors' => null
            ]);
            
            return true;
        }
        
        return false;
    }
    
    private function mapStatusToServiceNow($status)
    {
        $mapping = [
            'open' => '1',      
            'in_progress' => '2',  
            'resolved' => '6',  
            'closed' => '7'     
        ];
        
        return $mapping[$status] ?? '1';
    }
}