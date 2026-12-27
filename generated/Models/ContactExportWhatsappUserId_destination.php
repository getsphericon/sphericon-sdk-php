<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\ParseNodeHelper;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * Composed type wrapper for classes ContactExportWhatsappUserId_destinationMember1, string
*/
class ContactExportWhatsappUserId_destination implements BackedModel, ComposedTypeWrapper, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new ContactExportWhatsappUserId_destination and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactExportWhatsappUserId_destination
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactExportWhatsappUserId_destination {
        $result = new ContactExportWhatsappUserId_destination();
        if ($parseNode->getStringValue() !== null) {
            $result->setString($parseNode->getStringValue());
        } else {
            $result->setContactExportWhatsappUserIdDestinationMember1(new ContactExportWhatsappUserId_destinationMember1());
        }
        return $result;
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the ContactExportWhatsappUserId_destinationMember1 property value. Composed type representation for type ContactExportWhatsappUserId_destinationMember1
     * @return ContactExportWhatsappUserId_destinationMember1|null
    */
    public function getContactExportWhatsappUserIdDestinationMember1(): ?ContactExportWhatsappUserId_destinationMember1 {
        $val = $this->getBackingStore()->get('contactExportWhatsappUserId_destinationMember1');
        if (is_null($val) || $val instanceof ContactExportWhatsappUserId_destinationMember1) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'contactExportWhatsappUserId_destinationMember1'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getContactExportWhatsappUserIdDestinationMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getContactExportWhatsappUserIdDestinationMember1());
        }
        return [];
    }

    /**
     * Gets the string property value. Composed type representation for type string
     * @return string|null
    */
    public function getString(): ?string {
        $val = $this->getBackingStore()->get('string');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'string'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getString() !== null) {
            $writer->writeStringValue(null, $this->getString());
        } else {
            $writer->writeObjectValue(null, $this->getContactExportWhatsappUserIdDestinationMember1());
        }
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the ContactExportWhatsappUserId_destinationMember1 property value. Composed type representation for type ContactExportWhatsappUserId_destinationMember1
     * @param ContactExportWhatsappUserId_destinationMember1|null $value Value to set for the ContactExportWhatsappUserId_destinationMember1 property.
    */
    public function setContactExportWhatsappUserIdDestinationMember1(?ContactExportWhatsappUserId_destinationMember1 $value): void {
        $this->getBackingStore()->set('contactExportWhatsappUserId_destinationMember1', $value);
    }

    /**
     * Sets the string property value. Composed type representation for type string
     * @param string|null $value Value to set for the string property.
    */
    public function setString(?string $value): void {
        $this->getBackingStore()->set('string', $value);
    }

}
