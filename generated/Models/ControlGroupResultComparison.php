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
 * One Result of the Workspace's Results list in a Control group period (ADR 0404)
*/
class ControlGroupResultComparison implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new ControlGroupResultComparison and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ControlGroupResultComparison
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ControlGroupResultComparison {
        return new ControlGroupResultComparison();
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
     * Gets the contactShare property value. The share of the Contacts of each side, 0 to 1, with at least one Event of the Result from thestart of the period to its end, by the Event's own time: a Contact counts once, however many ithad. The Events counted are those of the Summary that have a Contact: loaded history and Eventsa later Identify linked are in, an order Event sent by the tracker is not. Read from the Eventswhen the report is, so a new Result has its figures for every period at once.
     * @return ControlGroupComparison|null
    */
    public function getContactShare(): ?ControlGroupComparison {
        $val = $this->getBackingStore()->get('contactShare');
        if (is_null($val) || $val instanceof ControlGroupComparison) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'contactShare'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'contactShare' => fn(ParseNode $n) => $o->setContactShare($n->getObjectValue([ControlGroupComparison::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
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
        $writer->writeObjectValue('contactShare', $this->getContactShare());
        $writer->writeStringValue('name', $this->getName());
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
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the contactShare property value. The share of the Contacts of each side, 0 to 1, with at least one Event of the Result from thestart of the period to its end, by the Event's own time: a Contact counts once, however many ithad. The Events counted are those of the Summary that have a Contact: loaded history and Eventsa later Identify linked are in, an order Event sent by the tracker is not. Read from the Eventswhen the report is, so a new Result has its figures for every period at once.
     * @param ControlGroupComparison|null $value Value to set for the contactShare property.
    */
    public function setContactShare(?ControlGroupComparison $value): void {
        $this->getBackingStore()->set('contactShare', $value);
    }

    /**
     * Sets the name property value. Surrounding spaces are trimmed; a name empty then is refused (400)
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->getBackingStore()->set('name', $value);
    }

    /**
     * Sets the resultId property value. An id: a decimal string
     * @param string|null $value Value to set for the resultId property.
    */
    public function setResultId(?string $value): void {
        $this->getBackingStore()->set('resultId', $value);
    }

}
