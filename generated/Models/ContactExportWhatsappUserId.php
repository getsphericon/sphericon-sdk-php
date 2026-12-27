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
 * A WhatsApp user id keyed to the contact's number (ADR 0155)
*/
class ContactExportWhatsappUserId implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new ContactExportWhatsappUserId and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactExportWhatsappUserId
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactExportWhatsappUserId {
        return new ContactExportWhatsappUserId();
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
     * Gets the createdAt property value. Creation timestamp
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        $val = $this->getBackingStore()->get('createdAt');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'createdAt'");
    }

    /**
     * Gets the destination property value. The number the id stands for, or its hash once its contact was erased
     * @return ContactExportWhatsappUserId_destination|null
    */
    public function getDestination(): ?ContactExportWhatsappUserId_destination {
        $val = $this->getBackingStore()->get('destination');
        if (is_null($val) || $val instanceof ContactExportWhatsappUserId_destination) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'destination'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'destination' => fn(ParseNode $n) => $o->setDestination($n->getObjectValue([ContactExportWhatsappUserId_destination::class, 'createFromDiscriminatorValue'])),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'whatsappUserId' => fn(ParseNode $n) => $o->setWhatsappUserId($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        $val = $this->getBackingStore()->get('id');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'id'");
    }

    /**
     * Gets the whatsappUserId property value. The person's id in one WhatsApp business portfolio
     * @return string|null
    */
    public function getWhatsappUserId(): ?string {
        $val = $this->getBackingStore()->get('whatsappUserId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'whatsappUserId'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeObjectValue('destination', $this->getDestination());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeStringValue('whatsappUserId', $this->getWhatsappUserId());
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
     * Sets the createdAt property value. Creation timestamp
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->getBackingStore()->set('createdAt', $value);
    }

    /**
     * Sets the destination property value. The number the id stands for, or its hash once its contact was erased
     * @param ContactExportWhatsappUserId_destination|null $value Value to set for the destination property.
    */
    public function setDestination(?ContactExportWhatsappUserId_destination $value): void {
        $this->getBackingStore()->set('destination', $value);
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->getBackingStore()->set('id', $value);
    }

    /**
     * Sets the whatsappUserId property value. The person's id in one WhatsApp business portfolio
     * @param string|null $value Value to set for the whatsappUserId property.
    */
    public function setWhatsappUserId(?string $value): void {
        $this->getBackingStore()->set('whatsappUserId', $value);
    }

}
