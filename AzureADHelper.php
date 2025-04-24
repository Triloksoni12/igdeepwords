<?php
use League\OAuth2\Client\Provider\GenericProvider;
use Microsoft\Graph\Beta\GraphServiceClient;
use Microsoft\Graph\Beta\Models\Group;
use Microsoft\Kiota\Authentication\Oauth\AuthorizationCodeCredential;
use Microsoft\Kiota\Authentication\Oauth\ClientCredentialContext;

class AzureADHelper {
    private $provider;
    private $graphServiceClient;
    private $config;

    public function __construct() {
        $this->config = require __DIR__ . '/azure_ad_config.php';
        $this->provider = new GenericProvider([
            'clientId' => $this->config['clientId'],
            'clientSecret' => $this->config['clientSecret'],
            'redirectUri' => $this->config['redirectUri'],
            'urlAuthorize' => "https://login.microsoftonline.com/{$this->config['tenantId']}/oauth2/v2.0/authorize",
            'urlAccessToken' => "https://login.microsoftonline.com/{$this->config['tenantId']}/oauth2/v2.0/token",
            'urlResourceOwnerDetails' => '',
            'scopes' => ['User.Read', 'Group.Read.All']
        ]);
    }

    public function getAuthorizationUrl() {
        return $this->provider->getAuthorizationUrl();
    }

    public function getState() {
        return $this->provider->getState();
    }

    public function getAccessToken($code) {
        return $this->provider->getAccessToken('authorization_code', [
            'code' => $code
        ]);
    }

    public function initializeGraphForUserAuth($accessToken) {
        $tokenCredential = new AuthorizationCodeCredential(
            $this->config['clientId'],
            $this->config['clientSecret'],
            $this->config['redirectUri'],
            new ClientCredentialContext($accessToken)
        );

        $this->graphServiceClient = new GraphServiceClient($tokenCredential);
    }

    public function getUserGroups() {
        if (!$this->graphServiceClient) {
            throw new \Exception('Graph client not initialized. Call initializeGraphForUserAuth first.');
        }

        $groups = $this->graphServiceClient->me()->memberOf()->get()->wait();
        return $groups->getValue();
    }
}