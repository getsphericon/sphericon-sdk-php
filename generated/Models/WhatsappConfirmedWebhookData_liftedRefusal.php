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
 * Composed type wrapper for classes bool, WhatsappConfirmedWebhookData_liftedRefusalMember1
*/
class WhatsappConfirmedWebhookData_liftedRefusal implements BackedModel, ComposedTypeWrapper, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WhatsappConfirmedWebhookData_liftedRefusal and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsappConfirmedWebhookData_liftedRefusal
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsappConfirmedWebhookData_liftedRefusal {
        $result = new WhatsappConfirmedWebhookData_liftedRefusal();
        if ($parseNode->getBooleanValue() !== null) {
            $result->setBoolean($parseNode->getBooleanValue());
        } else {
            $result->setWhatsappConfirmedWebhookDataLiftedRefusalMember1(new WhatsappConfirmedWebhookData_liftedRefusalMember1());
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
     * Gets the boolean property value. Composed type representation for type bool
     * @return bool|null
    */
    public function getBoolean(): ?bool {
        $val = $this->getBackingStore()->get('boolean');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'boolean'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        if ($this->getWhatsappConfirmedWebhookDataLiftedRefusalMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWhatsappConfirmedWebhookDataLiftedRefusalMember1());
        }
        return [];
    }

    /**
     * Gets the WhatsappConfirmedWebhookData_liftedRefusalMember1 property value. Composed type representation for type WhatsappConfirmedWebhookData_liftedRefusalMember1
     * @return WhatsappConfirmedWebhookData_liftedRefusalMember1|null
    */
    public function getWhatsappConfirmedWebhookDataLiftedRefusalMember1(): ?WhatsappConfirmedWebhookData_liftedRefusalMember1 {
        $val = $this->getBackingStore()->get('whatsappConfirmedWebhookData_liftedRefusalMember1');
        if (is_null($val) || $val instanceof WhatsappConfirmedWebhookData_liftedRefusalMember1) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'whatsappConfirmedWebhookData_liftedRefusalMember1'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getBoolean() !== null) {
            $writer->writeBooleanValue(null, $this->getBoolean());
        } else {
            $writer->writeObjectValue(null, $this->getWhatsappConfirmedWebhookDataLiftedRefusalMember1());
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
     * Sets the boolean property value. Composed type representation for type bool
     * @param bool|null $value Value to set for the boolean property.
    */
    public function setBoolean(?bool $value): void {
        $this->getBackingStore()->set('boolean', $value);
    }

    /**
     * Sets the WhatsappConfirmedWebhookData_liftedRefusalMember1 property value. Composed type representation for type WhatsappConfirmedWebhookData_liftedRefusalMember1
     * @param WhatsappConfirmedWebhookData_liftedRefusalMember1|null $value Value to set for the WhatsappConfirmedWebhookData_liftedRefusalMember1 property.
    */
    public function setWhatsappConfirmedWebhookDataLiftedRefusalMember1(?WhatsappConfirmedWebhookData_liftedRefusalMember1 $value): void {
        $this->getBackingStore()->set('whatsappConfirmedWebhookData_liftedRefusalMember1', $value);
    }

}
