<?php

namespace Sphericon\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * The data of `whatsapp.number_changed` (ADR 0155)
*/
class WhatsappNumberChangedWebhookData implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WhatsappNumberChangedWebhookData and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsappNumberChangedWebhookData
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsappNumberChangedWebhookData {
        return new WhatsappNumberChangedWebhookData();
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
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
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
     * @return WhatsappNumberChangedWebhookData_email|null
    */
    public function getEmail(): ?WhatsappNumberChangedWebhookData_email {
        $val = $this->getBackingStore()->get('email');
        if (is_null($val) || $val instanceof WhatsappNumberChangedWebhookData_email) {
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
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getStringValue()),
            'email' => fn(ParseNode $n) => $o->setEmail($n->getObjectValue([WhatsappNumberChangedWebhookData_email::class, 'createFromDiscriminatorValue'])),
            'newPhone' => fn(ParseNode $n) => $o->setNewPhone($n->getObjectValue([WhatsappNumberChangedWebhookData_newPhone::class, 'createFromDiscriminatorValue'])),
            'observedAt' => fn(ParseNode $n) => $o->setObservedAt($n->getDateTimeValue()),
            'oldPhone' => fn(ParseNode $n) => $o->setOldPhone($n->getStringValue()),
        ];
    }

    /**
     * Gets the newPhone property value. The number the person has now, in E.164; null when WhatsApp did not tell it
     * @return WhatsappNumberChangedWebhookData_newPhone|null
    */
    public function getNewPhone(): ?WhatsappNumberChangedWebhookData_newPhone {
        $val = $this->getBackingStore()->get('newPhone');
        if (is_null($val) || $val instanceof WhatsappNumberChangedWebhookData_newPhone) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'newPhone'");
    }

    /**
     * Gets the observedAt property value. The observedAt property
     * @return DateTime|null
    */
    public function getObservedAt(): ?DateTime {
        $val = $this->getBackingStore()->get('observedAt');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'observedAt'");
    }

    /**
     * Gets the oldPhone property value. The number the person had before, in E.164: the Contact's, which keeps its consent
     * @return string|null
    */
    public function getOldPhone(): ?string {
        $val = $this->getBackingStore()->get('oldPhone');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'oldPhone'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('contactId', $this->getContactId());
        $writer->writeObjectValue('email', $this->getEmail());
        $writer->writeObjectValue('newPhone', $this->getNewPhone());
        $writer->writeDateTimeValue('observedAt', $this->getObservedAt());
        $writer->writeStringValue('oldPhone', $this->getOldPhone());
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
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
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
     * @param WhatsappNumberChangedWebhookData_email|null $value Value to set for the email property.
    */
    public function setEmail(?WhatsappNumberChangedWebhookData_email $value): void {
        $this->getBackingStore()->set('email', $value);
    }

    /**
     * Sets the newPhone property value. The number the person has now, in E.164; null when WhatsApp did not tell it
     * @param WhatsappNumberChangedWebhookData_newPhone|null $value Value to set for the newPhone property.
    */
    public function setNewPhone(?WhatsappNumberChangedWebhookData_newPhone $value): void {
        $this->getBackingStore()->set('newPhone', $value);
    }

    /**
     * Sets the observedAt property value. The observedAt property
     * @param DateTime|null $value Value to set for the observedAt property.
    */
    public function setObservedAt(?DateTime $value): void {
        $this->getBackingStore()->set('observedAt', $value);
    }

    /**
     * Sets the oldPhone property value. The number the person had before, in E.164: the Contact's, which keeps its consent
     * @param string|null $value Value to set for the oldPhone property.
    */
    public function setOldPhone(?string $value): void {
        $this->getBackingStore()->set('oldPhone', $value);
    }

}
