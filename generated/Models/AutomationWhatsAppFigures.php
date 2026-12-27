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
 * WhatsApp delivery and engagement for this Automation.
*/
class AutomationWhatsAppFigures implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AutomationWhatsAppFigures and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationWhatsAppFigures
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationWhatsAppFigures {
        return new AutomationWhatsAppFigures();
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
     * Gets the channel property value. The channel property
     * @return AutomationWhatsAppFigures_channel|null
    */
    public function getChannel(): ?AutomationWhatsAppFigures_channel {
        $val = $this->getBackingStore()->get('channel');
        if (is_null($val) || $val instanceof AutomationWhatsAppFigures_channel) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'channel'");
    }

    /**
     * Gets the clicks property value. Human click Events on this Channel, including repeated clicks.
     * @return int|null
    */
    public function getClicks(): ?int {
        $val = $this->getBackingStore()->get('clicks');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'clicks'");
    }

    /**
     * Gets the delivered property value. Outbound messages with a delivery stamp, or read with no delivery report.
     * @return int|null
    */
    public function getDelivered(): ?int {
        $val = $this->getBackingStore()->get('delivered');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'delivered'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(AutomationWhatsAppFigures_channel::class)),
            'clicks' => fn(ParseNode $n) => $o->setClicks($n->getIntegerValue()),
            'delivered' => fn(ParseNode $n) => $o->setDelivered($n->getIntegerValue()),
            'read' => fn(ParseNode $n) => $o->setRead($n->getIntegerValue()),
            'undelivered' => fn(ParseNode $n) => $o->setUndelivered($n->getIntegerValue()),
            'unsubscribed' => fn(ParseNode $n) => $o->setUnsubscribed($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the read property value. Outbound messages the person read; read receipts can be off, so no read does not mean unread.
     * @return int|null
    */
    public function getRead(): ?int {
        $val = $this->getBackingStore()->get('read');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'read'");
    }

    /**
     * Gets the undelivered property value. Outbound messages with an undelivered stamp.
     * @return int|null
    */
    public function getUndelivered(): ?int {
        $val = $this->getBackingStore()->get('undelivered');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'undelivered'");
    }

    /**
     * Gets the unsubscribed property value. Outbound messages answered by an opt-out. The count survives a Contact's Erasure.
     * @return int|null
    */
    public function getUnsubscribed(): ?int {
        $val = $this->getBackingStore()->get('unsubscribed');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'unsubscribed'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeIntegerValue('clicks', $this->getClicks());
        $writer->writeIntegerValue('delivered', $this->getDelivered());
        $writer->writeIntegerValue('read', $this->getRead());
        $writer->writeIntegerValue('undelivered', $this->getUndelivered());
        $writer->writeIntegerValue('unsubscribed', $this->getUnsubscribed());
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
     * Sets the channel property value. The channel property
     * @param AutomationWhatsAppFigures_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?AutomationWhatsAppFigures_channel $value): void {
        $this->getBackingStore()->set('channel', $value);
    }

    /**
     * Sets the clicks property value. Human click Events on this Channel, including repeated clicks.
     * @param int|null $value Value to set for the clicks property.
    */
    public function setClicks(?int $value): void {
        $this->getBackingStore()->set('clicks', $value);
    }

    /**
     * Sets the delivered property value. Outbound messages with a delivery stamp, or read with no delivery report.
     * @param int|null $value Value to set for the delivered property.
    */
    public function setDelivered(?int $value): void {
        $this->getBackingStore()->set('delivered', $value);
    }

    /**
     * Sets the read property value. Outbound messages the person read; read receipts can be off, so no read does not mean unread.
     * @param int|null $value Value to set for the read property.
    */
    public function setRead(?int $value): void {
        $this->getBackingStore()->set('read', $value);
    }

    /**
     * Sets the undelivered property value. Outbound messages with an undelivered stamp.
     * @param int|null $value Value to set for the undelivered property.
    */
    public function setUndelivered(?int $value): void {
        $this->getBackingStore()->set('undelivered', $value);
    }

    /**
     * Sets the unsubscribed property value. Outbound messages answered by an opt-out. The count survives a Contact's Erasure.
     * @param int|null $value Value to set for the unsubscribed property.
    */
    public function setUnsubscribed(?int $value): void {
        $this->getBackingStore()->set('unsubscribed', $value);
    }

}
