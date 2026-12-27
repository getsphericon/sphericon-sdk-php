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
 * One Result's figure over one Channel's messages
*/
class AutomationChannelResult implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AutomationChannelResult and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationChannelResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationChannelResult {
        return new AutomationChannelResult();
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
     * Gets the channel property value. A Channel a Contact has a Channel state on
     * @return ChannelStateChannel|null
    */
    public function getChannel(): ?ChannelStateChannel {
        $val = $this->getBackingStore()->get('channel');
        if (is_null($val) || $val instanceof ChannelStateChannel) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'channel'");
    }

    /**
     * Gets the count property value. Credited Events
     * @return int|null
    */
    public function getCount(): ?int {
        $val = $this->getBackingStore()->get('count');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'count'");
    }

    /**
     * Gets the counting property value. Share of the past credited, while partial
     * @return AutomationChannelResult_counting|null
    */
    public function getCounting(): ?AutomationChannelResult_counting {
        $val = $this->getBackingStore()->get('counting');
        if (is_null($val) || $val instanceof AutomationChannelResult_counting) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'counting'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(ChannelStateChannel::class)),
            'count' => fn(ParseNode $n) => $o->setCount($n->getIntegerValue()),
            'counting' => fn(ParseNode $n) => $o->setCounting($n->getObjectValue([AutomationChannelResult_counting::class, 'createFromDiscriminatorValue'])),
            'rate' => fn(ParseNode $n) => $o->setRate($n->getFloatValue()),
        ];
    }

    /**
     * Gets the rate property value. Share of tracked messages with one (0-1)
     * @return float|null
    */
    public function getRate(): ?float {
        $val = $this->getBackingStore()->get('rate');
        if (is_null($val) || is_float($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'rate'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeIntegerValue('count', $this->getCount());
        $writer->writeObjectValue('counting', $this->getCounting());
        $writer->writeFloatValue('rate', $this->getRate());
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
     * Sets the channel property value. A Channel a Contact has a Channel state on
     * @param ChannelStateChannel|null $value Value to set for the channel property.
    */
    public function setChannel(?ChannelStateChannel $value): void {
        $this->getBackingStore()->set('channel', $value);
    }

    /**
     * Sets the count property value. Credited Events
     * @param int|null $value Value to set for the count property.
    */
    public function setCount(?int $value): void {
        $this->getBackingStore()->set('count', $value);
    }

    /**
     * Sets the counting property value. Share of the past credited, while partial
     * @param AutomationChannelResult_counting|null $value Value to set for the counting property.
    */
    public function setCounting(?AutomationChannelResult_counting $value): void {
        $this->getBackingStore()->set('counting', $value);
    }

    /**
     * Sets the rate property value. Share of tracked messages with one (0-1)
     * @param float|null $value Value to set for the rate property.
    */
    public function setRate(?float $value): void {
        $this->getBackingStore()->set('rate', $value);
    }

}
