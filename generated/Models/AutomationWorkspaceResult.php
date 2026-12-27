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
 * One Result of the Workspace's list over the Automation's whole history (ADR 0404)
*/
class AutomationWorkspaceResult implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AutomationWorkspaceResult and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationWorkspaceResult
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationWorkspaceResult {
        return new AutomationWorkspaceResult();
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
     * Gets the afterEnd property value. Those of `count` that happened after the Enrollment that sent the clicked message ended
     * @return int|null
    */
    public function getAfterEnd(): ?int {
        $val = $this->getBackingStore()->get('afterEnd');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'afterEnd'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the channels property value. The same figure for each Channel that has sent
     * @return array<AutomationChannelResult>|null
    */
    public function getChannels(): ?array {
        $val = $this->getBackingStore()->get('channels');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, AutomationChannelResult::class);
            /** @var array<AutomationChannelResult>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'channels'");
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
     * @return AutomationWorkspaceResult_counting|null
    */
    public function getCounting(): ?AutomationWorkspaceResult_counting {
        $val = $this->getBackingStore()->get('counting');
        if (is_null($val) || $val instanceof AutomationWorkspaceResult_counting) {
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
            'afterEnd' => fn(ParseNode $n) => $o->setAfterEnd($n->getIntegerValue()),
            'channels' => fn(ParseNode $n) => $o->setChannels($n->getCollectionOfObjectValues([AutomationChannelResult::class, 'createFromDiscriminatorValue'])),
            'count' => fn(ParseNode $n) => $o->setCount($n->getIntegerValue()),
            'counting' => fn(ParseNode $n) => $o->setCounting($n->getObjectValue([AutomationWorkspaceResult_counting::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'rate' => fn(ParseNode $n) => $o->setRate($n->getFloatValue()),
            'resultId' => fn(ParseNode $n) => $o->setResultId($n->getStringValue()),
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('afterEnd', $this->getAfterEnd());
        $writer->writeCollectionOfObjectValues('channels', $this->getChannels());
        $writer->writeIntegerValue('count', $this->getCount());
        $writer->writeObjectValue('counting', $this->getCounting());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeFloatValue('rate', $this->getRate());
        $writer->writeStringValue('resultId', $this->getResultId());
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
     * Sets the afterEnd property value. Those of `count` that happened after the Enrollment that sent the clicked message ended
     * @param int|null $value Value to set for the afterEnd property.
    */
    public function setAfterEnd(?int $value): void {
        $this->getBackingStore()->set('afterEnd', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the channels property value. The same figure for each Channel that has sent
     * @param array<AutomationChannelResult>|null $value Value to set for the channels property.
    */
    public function setChannels(?array $value): void {
        $this->getBackingStore()->set('channels', $value);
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
     * @param AutomationWorkspaceResult_counting|null $value Value to set for the counting property.
    */
    public function setCounting(?AutomationWorkspaceResult_counting $value): void {
        $this->getBackingStore()->set('counting', $value);
    }

    /**
     * Sets the name property value. Surrounding spaces are trimmed; a name empty then is refused (400)
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->getBackingStore()->set('name', $value);
    }

    /**
     * Sets the rate property value. Share of tracked messages with one (0-1)
     * @param float|null $value Value to set for the rate property.
    */
    public function setRate(?float $value): void {
        $this->getBackingStore()->set('rate', $value);
    }

    /**
     * Sets the resultId property value. An id: a decimal string
     * @param string|null $value Value to set for the resultId property.
    */
    public function setResultId(?string $value): void {
        $this->getBackingStore()->set('resultId', $value);
    }

}
