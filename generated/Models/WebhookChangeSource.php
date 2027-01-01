<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * What made the change a delivery tells of: whose request, page or message published the event. An event published later in answer to a change, by a Rule, an Automation or a background job, says `system` and not the source of the change it answers. A User or a staff member is never identified here.
*/
class WebhookChangeSource implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WebhookChangeSource and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WebhookChangeSource
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WebhookChangeSource {
        return new WebhookChangeSource();
    }

    /**
     * Gets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @return array<string, mixed>|null
    */
    public function getAdditionalData(): ?array {
        $val = $this->getBackingStore()->get('additionalData');
        if (is_null($val) || is_array($val)) {
            /** @var array<string, mixed>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'additionalData'");
    }

    /**
     * Gets the apiTokenId property value. The API token of an `api_token` change, by its id: a receiver that writes with the token knows its own changes by it. Null for every other kind
     * @return EntityId|null
    */
    public function getApiTokenId(): ?EntityId {
        $val = $this->getBackingStore()->get('apiTokenId');
        if (is_null($val) || $val instanceof EntityId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'apiTokenId'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'apiTokenId' => fn(ParseNode $n) => $o->setApiTokenId($n->getObjectValue([EntityId::class, 'createFromDiscriminatorValue'])),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getStringValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind, an open enum (ADR 0345): `WebhookChangeSourceKind` lists the kinds known today, and a later release may add one, so a receiver accepts a string it does not know. `contact`: the person themselves, known or not, by a page, a link, a form or a message to a bot. `user`: a User signed in to the app. `api_token`: a request with an API token of the Workspace. `organization_token`: a request with an Organization token. `personal_token`: a request with a Personal token. `agent_connection`: a request through an Agent connection. `staff`: the platform's own staff. `system`: the app (a Rule, an Automation, a background job), or a provider or another connected service that reported it.
     * @return string|null
    */
    public function getKind(): ?string {
        $val = $this->getBackingStore()->get('kind');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'kind'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('apiTokenId', $this->getApiTokenId());
        $writer->writeStringValue('kind', $this->getKind());
        $writer->writeAdditionalData($this->getAdditionalData());
    }

    /**
     * Sets the AdditionalData property value. Stores additional data not described in the OpenAPI description found when deserializing. Can be used for serialization as well.
     * @param array<string,mixed> $value Value to set for the AdditionalData property.
    */
    public function setAdditionalData(?array $value): void {
        $this->getBackingStore()->set('additionalData', $value);
    }

    /**
     * Sets the apiTokenId property value. The API token of an `api_token` change, by its id: a receiver that writes with the token knows its own changes by it. Null for every other kind
     * @param EntityId|null $value Value to set for the apiTokenId property.
    */
    public function setApiTokenId(?EntityId $value): void {
        $this->getBackingStore()->set('apiTokenId', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the kind property value. The kind, an open enum (ADR 0345): `WebhookChangeSourceKind` lists the kinds known today, and a later release may add one, so a receiver accepts a string it does not know. `contact`: the person themselves, known or not, by a page, a link, a form or a message to a bot. `user`: a User signed in to the app. `api_token`: a request with an API token of the Workspace. `organization_token`: a request with an Organization token. `personal_token`: a request with a Personal token. `agent_connection`: a request through an Agent connection. `staff`: the platform's own staff. `system`: the app (a Rule, an Automation, a background job), or a provider or another connected service that reported it.
     * @param string|null $value Value to set for the kind property.
    */
    public function setKind(?string $value): void {
        $this->getBackingStore()->set('kind', $value);
    }

}
