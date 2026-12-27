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
 * What one Channel's messages led to. The count is by the day of the Event, the rate is of thetracked messages sent on those days, whenever the Event came: do not divide one by the other.
*/
class AnalyticsResultChannel implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AnalyticsResultChannel and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AnalyticsResultChannel
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AnalyticsResultChannel {
        return new AnalyticsResultChannel();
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
     * Gets the channel property value. A Channel a Result's figures are split by
     * @return AnalyticsResultChannelName|null
    */
    public function getChannel(): ?AnalyticsResultChannelName {
        $val = $this->getBackingStore()->get('channel');
        if (is_null($val) || $val instanceof AnalyticsResultChannelName) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'channel'");
    }

    /**
     * Gets the current property value. A report's figure of one Result over its messages (ADR 0404)
     * @return WorkspaceResultFigure|null
    */
    public function getCurrent(): ?WorkspaceResultFigure {
        $val = $this->getBackingStore()->get('current');
        if (is_null($val) || $val instanceof WorkspaceResultFigure) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'current'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(AnalyticsResultChannelName::class)),
            'current' => fn(ParseNode $n) => $o->setCurrent($n->getObjectValue([WorkspaceResultFigure::class, 'createFromDiscriminatorValue'])),
            'previous' => fn(ParseNode $n) => $o->setPrevious($n->getObjectValue([WorkspaceResultFigure::class, 'createFromDiscriminatorValue'])),
            'previousTracked' => fn(ParseNode $n) => $o->setPreviousTracked($n->getIntegerValue()),
            'tracked' => fn(ParseNode $n) => $o->setTracked($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the previous property value. A report's figure of one Result over its messages (ADR 0404)
     * @return WorkspaceResultFigure|null
    */
    public function getPrevious(): ?WorkspaceResultFigure {
        $val = $this->getBackingStore()->get('previous');
        if (is_null($val) || $val instanceof WorkspaceResultFigure) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'previous'");
    }

    /**
     * Gets the previousTracked property value. The previousTracked property
     * @return int|null
    */
    public function getPreviousTracked(): ?int {
        $val = $this->getBackingStore()->get('previousTracked');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'previousTracked'");
    }

    /**
     * Gets the tracked property value. Tracked messages sent in the period: the rate's denominator
     * @return int|null
    */
    public function getTracked(): ?int {
        $val = $this->getBackingStore()->get('tracked');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'tracked'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeObjectValue('current', $this->getCurrent());
        $writer->writeObjectValue('previous', $this->getPrevious());
        $writer->writeIntegerValue('previousTracked', $this->getPreviousTracked());
        $writer->writeIntegerValue('tracked', $this->getTracked());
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
     * Sets the channel property value. A Channel a Result's figures are split by
     * @param AnalyticsResultChannelName|null $value Value to set for the channel property.
    */
    public function setChannel(?AnalyticsResultChannelName $value): void {
        $this->getBackingStore()->set('channel', $value);
    }

    /**
     * Sets the current property value. A report's figure of one Result over its messages (ADR 0404)
     * @param WorkspaceResultFigure|null $value Value to set for the current property.
    */
    public function setCurrent(?WorkspaceResultFigure $value): void {
        $this->getBackingStore()->set('current', $value);
    }

    /**
     * Sets the previous property value. A report's figure of one Result over its messages (ADR 0404)
     * @param WorkspaceResultFigure|null $value Value to set for the previous property.
    */
    public function setPrevious(?WorkspaceResultFigure $value): void {
        $this->getBackingStore()->set('previous', $value);
    }

    /**
     * Sets the previousTracked property value. The previousTracked property
     * @param int|null $value Value to set for the previousTracked property.
    */
    public function setPreviousTracked(?int $value): void {
        $this->getBackingStore()->set('previousTracked', $value);
    }

    /**
     * Sets the tracked property value. Tracked messages sent in the period: the rate's denominator
     * @param int|null $value Value to set for the tracked property.
    */
    public function setTracked(?int $value): void {
        $this->getBackingStore()->set('tracked', $value);
    }

}
