<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Request body for updating a webhook endpoint
*/
class UpdateWebhookInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new UpdateWebhookInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateWebhookInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateWebhookInput {
        return new UpdateWebhookInput();
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the enabled property value. Whether the endpoint receives deliveries. Those queued before it is turned off wait, and go out once it is turned on, the oldest first, unless they are more than 72 hours old. Events that happen while it is off are not sent later.
     * @return bool|null
    */
    public function getEnabled(): ?bool {
        $val = $this->getBackingStore()->get('enabled');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'enabled'");
    }

    /**
     * Gets the eventTypes property value. Event selections. An empty filter receives all ordinary live Workspace Events. Operational Events always require explicit selection.
     * @return array<WebhookEventSelectionInput>|null
    */
    public function getEventTypes(): ?array {
        $val = $this->getBackingStore()->get('eventTypes');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, WebhookEventSelectionInput::class);
            /** @var array<WebhookEventSelectionInput>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'eventTypes'");
    }

    /**
     * Gets the excludedApiTokenIds property value. The API tokens whose changes the endpoint leaves out, by id: an Event a request with one of them publishes is not sent here, whatever the Event selections. What the app does later in answer, such as an Action of a Rule or a Step of an Automation, and what a background job finishes is sent. What the change does at once is part of it: an Enrollment that an opt-out ends is not sent. The list replaces the current one, and an empty list leaves nothing out. A token added is an API token of this Workspace that is not revoked: not a Personal token, an Agent connection or an Organization token. A revoked one already in the list may stay.
     * @return array<string>|null
    */
    public function getExcludedApiTokenIds(): ?array {
        $val = $this->getBackingStore()->get('excludedApiTokenIds');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, 'string');
            /** @var array<string>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'excludedApiTokenIds'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'enabled' => fn(ParseNode $n) => $o->setEnabled($n->getBooleanValue()),
            'eventTypes' => fn(ParseNode $n) => $o->setEventTypes($n->getCollectionOfObjectValues([WebhookEventSelectionInput::class, 'createFromDiscriminatorValue'])),
            'excludedApiTokenIds' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setExcludedApiTokenIds($val);
            },
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
        ];
    }

    /**
     * Gets the url property value. Destination URL (absolute http or https)
     * @return string|null
    */
    public function getUrl(): ?string {
        $val = $this->getBackingStore()->get('url');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'url'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('enabled', $this->getEnabled());
        $writer->writeCollectionOfObjectValues('eventTypes', $this->getEventTypes());
        $writer->writeCollectionOfPrimitiveValues('excludedApiTokenIds', $this->getExcludedApiTokenIds());
        $writer->writeStringValue('url', $this->getUrl());
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the enabled property value. Whether the endpoint receives deliveries. Those queued before it is turned off wait, and go out once it is turned on, the oldest first, unless they are more than 72 hours old. Events that happen while it is off are not sent later.
     * @param bool|null $value Value to set for the enabled property.
    */
    public function setEnabled(?bool $value): void {
        $this->getBackingStore()->set('enabled', $value);
    }

    /**
     * Sets the eventTypes property value. Event selections. An empty filter receives all ordinary live Workspace Events. Operational Events always require explicit selection.
     * @param array<WebhookEventSelectionInput>|null $value Value to set for the eventTypes property.
    */
    public function setEventTypes(?array $value): void {
        $this->getBackingStore()->set('eventTypes', $value);
    }

    /**
     * Sets the excludedApiTokenIds property value. The API tokens whose changes the endpoint leaves out, by id: an Event a request with one of them publishes is not sent here, whatever the Event selections. What the app does later in answer, such as an Action of a Rule or a Step of an Automation, and what a background job finishes is sent. What the change does at once is part of it: an Enrollment that an opt-out ends is not sent. The list replaces the current one, and an empty list leaves nothing out. A token added is an API token of this Workspace that is not revoked: not a Personal token, an Agent connection or an Organization token. A revoked one already in the list may stay.
     * @param array<string>|null $value Value to set for the excludedApiTokenIds property.
    */
    public function setExcludedApiTokenIds(?array $value): void {
        $this->getBackingStore()->set('excludedApiTokenIds', $value);
    }

    /**
     * Sets the url property value. Destination URL (absolute http or https)
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->getBackingStore()->set('url', $value);
    }

}
