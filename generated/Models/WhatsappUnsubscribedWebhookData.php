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
 * The data of `whatsapp.unsubscribed`
*/
class WhatsappUnsubscribedWebhookData implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WhatsappUnsubscribedWebhookData and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsappUnsubscribedWebhookData
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsappUnsubscribedWebhookData {
        return new WhatsappUnsubscribedWebhookData();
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
     * Gets the automationId property value. The automationId property
     * @return EntityId|null
    */
    public function getAutomationId(): ?EntityId {
        $val = $this->getBackingStore()->get('automationId');
        if (is_null($val) || $val instanceof EntityId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'automationId'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the broadcastId property value. The broadcastId property
     * @return EntityId|null
    */
    public function getBroadcastId(): ?EntityId {
        $val = $this->getBackingStore()->get('broadcastId');
        if (is_null($val) || $val instanceof EntityId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'broadcastId'");
    }

    /**
     * Gets the contactId property value. An id: a decimal string
     * @return string|null
    */
    public function getContactId(): ?string {
        $val = $this->getBackingStore()->get('contactId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'contactId'");
    }

    /**
     * Gets the email property value. The email property
     * @return WhatsappUnsubscribedWebhookData_email|null
    */
    public function getEmail(): ?WhatsappUnsubscribedWebhookData_email {
        $val = $this->getBackingStore()->get('email');
        if (is_null($val) || $val instanceof WhatsappUnsubscribedWebhookData_email) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'email'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'automationId' => fn(ParseNode $n) => $o->setAutomationId($n->getObjectValue([EntityId::class, 'createFromDiscriminatorValue'])),
            'broadcastId' => fn(ParseNode $n) => $o->setBroadcastId($n->getObjectValue([EntityId::class, 'createFromDiscriminatorValue'])),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([WhatsappUnsubscribedWebhookData_email::class, 'createFromDiscriminatorValue'])),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'scope' => fn(ParseNode $n) => $o->setScope($n->getObjectValue([OptOutWebhookScope::class, 'createFromDiscriminatorValue'])),
            'via' => fn(ParseNode $n) => $o->setVia($n->getEnumValue(OptOutVia::class)),
        ];
    }

    /**
     * Gets the phone property value. The number that opted out, in E.164
     * @return string|null
    */
    public function getPhone(): ?string {
        $val = $this->getBackingStore()->get('phone');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'phone'");
    }

    /**
     * Gets the scope property value. The Sending source left: everything, but for one chosen on the Preference page
     * @return OptOutWebhookScope|null
    */
    public function getScope(): ?OptOutWebhookScope {
        $val = $this->getBackingStore()->get('scope');
        if (is_null($val) || $val instanceof OptOutWebhookScope) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'scope'");
    }

    /**
     * Gets the via property value. How the person stopped
     * @return OptOutVia|null
    */
    public function getVia(): ?OptOutVia {
        $val = $this->getBackingStore()->get('via');
        if (is_null($val) || $val instanceof OptOutVia) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'via'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('automationId', $this->getAutomationId());
        $writer->writeObjectValue('broadcastId', $this->getBroadcastId());
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeObjectValue('email', $this->getEmail());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeObjectValue('scope', $this->getScope());
        $writer->writeEnumValue('via', $this->getVia());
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
     * Sets the automationId property value. The automationId property
     * @param EntityId|null $value Value to set for the automationId property.
    */
    public function setAutomationId(?EntityId $value): void {
        $this->getBackingStore()->set('automationId', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the broadcastId property value. The broadcastId property
     * @param EntityId|null $value Value to set for the broadcastId property.
    */
    public function setBroadcastId(?EntityId $value): void {
        $this->getBackingStore()->set('broadcastId', $value);
    }

    /**
     * Sets the contactId property value. An id: a decimal string
     * @param string|null $value Value to set for the contactId property.
    */
    public function setContactId(?string $value): void {
        $this->getBackingStore()->set('contactId', $value);
    }

    /**
     * Sets the email property value. The email property
     * @param WhatsappUnsubscribedWebhookData_email|null $value Value to set for the email property.
    */
    public function setEmail(?WhatsappUnsubscribedWebhookData_email $value): void {
        $this->getBackingStore()->set('email', $value);
    }

    /**
     * Sets the phone property value. The number that opted out, in E.164
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->getBackingStore()->set('phone', $value);
    }

    /**
     * Sets the scope property value. The Sending source left: everything, but for one chosen on the Preference page
     * @param OptOutWebhookScope|null $value Value to set for the scope property.
    */
    public function setScope(?OptOutWebhookScope $value): void {
        $this->getBackingStore()->set('scope', $value);
    }

    /**
     * Sets the via property value. How the person stopped
     * @param OptOutVia|null $value Value to set for the via property.
    */
    public function setVia(?OptOutVia $value): void {
        $this->getBackingStore()->set('via', $value);
    }

}
