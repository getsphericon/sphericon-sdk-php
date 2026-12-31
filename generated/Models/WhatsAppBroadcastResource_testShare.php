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
 * Composed type wrapper for classes int, WhatsAppBroadcastResource_testShareMember1
*/
class WhatsAppBroadcastResource_testShare implements BackedModel, ComposedTypeWrapper, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WhatsAppBroadcastResource_testShare and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsAppBroadcastResource_testShare
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsAppBroadcastResource_testShare {
        $result = new WhatsAppBroadcastResource_testShare();
        if ($parseNode->getIntegerValue() !== null) {
            $result->setInteger($parseNode->getIntegerValue());
        } else {
            $result->setWhatsAppBroadcastResourceTestShareMember1(new WhatsAppBroadcastResource_testShareMember1());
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWhatsAppBroadcastResourceTestShareMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWhatsAppBroadcastResourceTestShareMember1());
        }
        return [];
    }

    /**
     * Gets the integer property value. Composed type representation for type int
     * @return int|null
    */
    public function getInteger(): ?int {
        $val = $this->getBackingStore()->get('integer');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'integer'");
    }

    /**
     * Gets the WhatsAppBroadcastResource_testShareMember1 property value. Composed type representation for type WhatsAppBroadcastResource_testShareMember1
     * @return WhatsAppBroadcastResource_testShareMember1|null
    */
    public function getWhatsAppBroadcastResourceTestShareMember1(): ?WhatsAppBroadcastResource_testShareMember1 {
        $val = $this->getBackingStore()->get('whatsAppBroadcastResource_testShareMember1');
        if (is_null($val) || $val instanceof WhatsAppBroadcastResource_testShareMember1) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'whatsAppBroadcastResource_testShareMember1'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getInteger() !== null) {
            $writer->writeIntegerValue(null, $this->getInteger());
        } else {
            $writer->writeObjectValue(null, $this->getWhatsAppBroadcastResourceTestShareMember1());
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
     * Sets the integer property value. Composed type representation for type int
     * @param int|null $value Value to set for the integer property.
    */
    public function setInteger(?int $value): void {
        $this->getBackingStore()->set('integer', $value);
    }

    /**
     * Sets the WhatsAppBroadcastResource_testShareMember1 property value. Composed type representation for type WhatsAppBroadcastResource_testShareMember1
     * @param WhatsAppBroadcastResource_testShareMember1|null $value Value to set for the WhatsAppBroadcastResource_testShareMember1 property.
    */
    public function setWhatsAppBroadcastResourceTestShareMember1(?WhatsAppBroadcastResource_testShareMember1 $value): void {
        $this->getBackingStore()->set('whatsAppBroadcastResource_testShareMember1', $value);
    }

}
