<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BlockchainService
{
    private $acaPyUrl;

    public function __construct()
    {
        $this->acaPyUrl = env('ACAPY_URL', 'http://localhost:8001');
    }

    /**
     * Get university DID and public key
     */
    public function getUniversityDID()
    {
        try {
            $response = Http::get($this->acaPyUrl . '/wallet/did/public');
            return $response->json();
        } catch (\Exception $e) {
            Log::error('BlockchainService::getUniversityDID - ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create a schema for academic credentials
     */
    public function createSchema()
    {
        try {
            $response = Http::post($this->acaPyUrl . '/schemas', [
                'schema_name' => 'AcademicDegree',
                'schema_version' => '1.0',
                'attributes' => [
                    'student_name',
                    'student_did',
                    'degree_type',
                    'option',
                    'mention',
                    'graduation_date',
                    'serial_number',
                    'university'
                ]
            ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('BlockchainService::createSchema - ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create credential definition from schema
     */
    public function createCredentialDefinition($schemaId)
    {
        try {
            $response = Http::post($this->acaPyUrl . '/credential-definitions', [
                'schema_id' => $schemaId,
                'support_revocation' => true,
                'revocation_registry_size' => 1000,
                'tag' => 'default'
            ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('BlockchainService::createCredentialDefinition - ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create student wallet and DID
     */
    public function createStudentWallet($studentId, $studentName)
    {
        try {
            // Create wallet for student
            $response = Http::post($this->acaPyUrl . '/multitenancy/wallet', [
                'wallet_name' => 'student_wallet_' . $studentId,
                'wallet_key' => 'student_key_' . $studentId,
                'wallet_type' => 'askar',
                'label' => $studentName,
                'wallet_dispatch_type' => 'default',
            ]);

            $walletData = $response->json();
            return $walletData;
        } catch (\Exception $e) {
            Log::error('BlockchainService::createStudentWallet - ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Issue credential to student
     */
    public function issueCredential($credentialData)
    {
        try {
            $credDefId = env('CREDENTIAL_DEFINITION_ID');

            $response = Http::post($this->acaPyUrl . '/issue-credential-2.0/send', [
                'credential_preview' => [
                    '@type' => 'issue-credential/2.0/credential-preview',
                    'attributes' => [
                        [
                            'name' => 'student_name',
                            'value' => $credentialData['student_name']
                        ],
                        [
                            'name' => 'student_did',
                            'value' => $credentialData['student_did']
                        ],
                        [
                            'name' => 'degree_type',
                            'value' => $credentialData['degree_type']
                        ],
                        [
                            'name' => 'option',
                            'value' => $credentialData['option']
                        ],
                        [
                            'name' => 'mention',
                            'value' => $credentialData['mention']
                        ],
                        [
                            'name' => 'graduation_date',
                            'value' => $credentialData['graduation_date']
                        ],
                        [
                            'name' => 'serial_number',
                            'value' => $credentialData['serial_number']
                        ],
                        [
                            'name' => 'university',
                            'value' => 'University of Buea'
                        ]
                    ]
                ],
                'filter' => [
                    'indy' => [
                        'cred_def_id' => $credDefId
                    ]
                ],
                'connection_id' => $credentialData['connection_id'],
                'auto_remove' => false,
                'comment' => 'Academic degree credential for ' . $credentialData['student_name']
            ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('BlockchainService::issueCredential - ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Verify credential by serial number
     */
    public function verifyCredential($serialNumber, $vcPayload)
    {
        try {
            $response = Http::post($this->acaPyUrl . '/present-proof-2.0/send-request', [
                'proof_request' => [
                    'name' => 'Degree Verification',
                    'version' => '1.0',
                    'requested_attributes' => [
                        'serial_number' => [
                            'name' => 'serial_number',
                            'restrictions' => [
                                ['cred_def_id' => env('CREDENTIAL_DEFINITION_ID')]
                            ]
                        ],
                        'student_name' => [
                            'name' => 'student_name',
                            'restrictions' => [
                                ['cred_def_id' => env('CREDENTIAL_DEFINITION_ID')]
                            ]
                        ],
                        'degree_type' => [
                            'name' => 'degree_type',
                            'restrictions' => [
                                ['cred_def_id' => env('CREDENTIAL_DEFINITION_ID')]
                            ]
                        ]
                    ],
                    'requested_predicates' => []
                ]
            ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('BlockchainService::verifyCredential - ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Revoke a credential
     */
    public function revokeCredential($credentialExchangeId)
    {
        try {
            $response = Http::post($this->acaPyUrl . '/revocation/revoke', [
                'cred_ex_id' => $credentialExchangeId,
                'publish' => true,
                'notify' => true,
                'comment' => 'Credential revoked by University of Buea'
            ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('BlockchainService::revokeCredential - ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Check agent status
     */
    public function getStatus()
    {
        try {
            $response = Http::get($this->acaPyUrl . '/status');
            return $response->json();
        } catch (\Exception $e) {
            Log::error('BlockchainService::getStatus - ' . $e->getMessage());
            return ['error' => 'ACA-Py agent not running'];
        }
    }
}