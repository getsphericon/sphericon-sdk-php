<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * One Result of the Workspace's list. A credit says which message was clicked before the Event,not that it caused it.
*/
class AnalyticsResult implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AnalyticsResult and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AnalyticsResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AnalyticsResult {
        return new AnalyticsResult();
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
     * Gets the channels property value. Their credited counts add up to `credited`
     * @return array<AnalyticsResultChannel>|null
    */
    public function getChannels(): ?array {
        $val = $this->getBackingStore()->get('channels');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, AnalyticsResultChannel::class);
            /** @var array<AnalyticsResultChannel>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'channels'");
    }

    /**
     * Gets the counting property value. Share of the past credited, while partial
     * @return AnalyticsResult_counting|null
    */
    public function getCounting(): ?AnalyticsResult_counting {
        $val = $this->getBackingStore()->get('counting');
        if (is_null($val) || $val instanceof AnalyticsResult_counting) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'counting'");
    }

    /**
     * Gets the current property value. The Events of one Result over some Report days: a count is by the day of the Event
     * @return AnalyticsResultCounts|null
    */
    public function getCurrent(): ?AnalyticsResultCounts {
        $val = $this->getBackingStore()->get('current');
        if (is_null($val) || $val instanceof AnalyticsResultCounts) {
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
            'channels' => fn(ParseNode $n) => $o->setChannels($n->getCollectionOfObjectValues([AnalyticsResultChannel::class, 'createFromDiscriminatorValue'])),
            'counting' => fn(ParseNode $n) => $o->setCounting($n->getObjectValue([AnalyticsResult_counting::class, 'createFromDiscriminatorValue'])),
            'current' => fn(ParseNode $n) => $o->setCurrent($n->getObjectValue([AnalyticsResultCounts::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'previous' => fn(ParseNode $n) => $o->setPrevious($n->getObjectValue([AnalyticsResultCounts::class, 'createFromDiscriminatorValue'])),
            'resultId' => fn(ParseNode $n) => $o->setResultId($n->getStringValue()),
            'series' => fn(ParseNode $n) => $o->setSeries($n->getCollectionOfObjectValues([AnalyticsResultCounts::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the name property value. Surrounding spaces are trimmed; a name empty then is refused (400)
     * @return string|null
    */
    public function getName(): ?string {
        $val = $this->getBackingStore()->get('name');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'name'");
    }

    /**
     * Gets the previous property value. The Events of one Result over some Report days: a count is by the day of the Event
     * @return AnalyticsResultCounts|null
    */
    public function getPrevious(): ?AnalyticsResultCounts {
        $val = $this->getBackingStore()->get('previous');
        if (is_null($val) || $val instanceof AnalyticsResultCounts) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'previous'");
    }

    /**
     * Gets the resultId property value. An id: a decimal string
     * @return string|null
    */
    public function getResultId(): ?string {
        $val = $this->getBackingStore()->get('resultId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'resultId'");
    }

    /**
     * Gets the series property value. The period by `interval`, oldest first; absent without `interval`
     * @return array<AnalyticsResultCounts>|null
    */
    public function getSeries(): ?array {
        $val = $this->getBackingStore()->get('series');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, AnalyticsResultCounts::class);
            /** @var array<AnalyticsResultCounts>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'series'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('channels', $this->getChannels());
        $writer->writeObjectValue('counting', $this->getCounting());
        $writer->writeObjectValue('current', $this->getCurrent());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('previous', $this->getPrevious());
        $writer->writeStringValue('resultId', $this->getResultId());
        $writer->writeCollectionOfObjectValues('series', $this->getSeries());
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
     * Sets the channels property value. Their credited counts add up to `credited`
     * @param array<AnalyticsResultChannel>|null $value Value to set for the channels property.
    */
    public function setChannels(?array $value): void {
        $this->getBackingStore()->set('channels', $value);
    }

    /**
     * Sets the counting property value. Share of the past credited, while partial
     * @param AnalyticsResult_counting|null $value Value to set for the counting property.
    */
    public function setCounting(?AnalyticsResult_counting $value): void {
        $this->getBackingStore()->set('counting', $value);
    }

    /**
     * Sets the current property value. The Events of one Result over some Report days: a count is by the day of the Event
     * @param AnalyticsResultCounts|null $value Value to set for the current property.
    */
    public function setCurrent(?AnalyticsResultCounts $value): void {
        $this->getBackingStore()->set('current', $value);
    }

    /**
     * Sets the name property value. Surrounding spaces are trimmed; a name empty then is refused (400)
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->getBackingStore()->set('name', $value);
    }

    /**
     * Sets the previous property value. The Events of one Result over some Report days: a count is by the day of the Event
     * @param AnalyticsResultCounts|null $value Value to set for the previous property.
    */
    public function setPrevious(?AnalyticsResultCounts $value): void {
        $this->getBackingStore()->set('previous', $value);
    }

    /**
     * Sets the resultId property value. An id: a decimal string
     * @param string|null $value Value to set for the resultId property.
    */
    public function setResultId(?string $value): void {
        $this->getBackingStore()->set('resultId', $value);
    }

    /**
     * Sets the series property value. The period by `interval`, oldest first; absent without `interval`
     * @param array<AnalyticsResultCounts>|null $value Value to set for the series property.
    */
    public function setSeries(?array $value): void {
        $this->getBackingStore()->set('series', $value);
    }

}
