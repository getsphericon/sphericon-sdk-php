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
 * A path of a Split against the first on one Result. It has no status and no direction: no Resultis called significant, since among many comparisons some differ by chance (ADR 0404)
*/
class WorkspaceResultComparison implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WorkspaceResultComparison and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkspaceResultComparison
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkspaceResultComparison {
        return new WorkspaceResultComparison();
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
     * Gets the control property value. The first path of the Split
     * @return ComparedPath|null
    */
    public function getControl(): ?ComparedPath {
        $val = $this->getBackingStore()->get('control');
        if (is_null($val) || $val instanceof ComparedPath) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'control'");
    }

    /**
     * Gets the difference property value. The path's share minus the control's
     * @return float|null
    */
    public function getDifference(): ?float {
        $val = $this->getBackingStore()->get('difference');
        if (is_null($val) || is_float($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'difference'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'control' => fn(ParseNode $n) => $o->setControl($n->getObjectValue([ComparedPath::class, 'createFromDiscriminatorValue'])),
            'difference' => fn(ParseNode $n) => $o->setDifference($n->getFloatValue()),
            'lower' => fn(ParseNode $n) => $o->setLower($n->getFloatValue()),
            'path' => fn(ParseNode $n) => $o->setPath($n->getObjectValue([ComparedPath::class, 'createFromDiscriminatorValue'])),
            'upper' => fn(ParseNode $n) => $o->setUpper($n->getFloatValue()),
        ];
    }

    /**
     * Gets the lower property value. The lower bound of the true difference, at the level the Split's other figures share (a Resultis not one of the comparisons that level is divided over; with no other figure it is dividedover the paths compared with the first); absent while the interval has no width to give
     * @return float|null
    */
    public function getLower(): ?float {
        $val = $this->getBackingStore()->get('lower');
        if (is_null($val) || is_float($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'lower'");
    }

    /**
     * Gets the path property value. The path compared with it
     * @return ComparedPath|null
    */
    public function getPath(): ?ComparedPath {
        $val = $this->getBackingStore()->get('path');
        if (is_null($val) || $val instanceof ComparedPath) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'path'");
    }

    /**
     * Gets the upper property value. The upper bound of the true difference, absent as `lower` is
     * @return float|null
    */
    public function getUpper(): ?float {
        $val = $this->getBackingStore()->get('upper');
        if (is_null($val) || is_float($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'upper'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('control', $this->getControl());
        $writer->writeFloatValue('difference', $this->getDifference());
        $writer->writeFloatValue('lower', $this->getLower());
        $writer->writeObjectValue('path', $this->getPath());
        $writer->writeFloatValue('upper', $this->getUpper());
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
     * Sets the control property value. The first path of the Split
     * @param ComparedPath|null $value Value to set for the control property.
    */
    public function setControl(?ComparedPath $value): void {
        $this->getBackingStore()->set('control', $value);
    }

    /**
     * Sets the difference property value. The path's share minus the control's
     * @param float|null $value Value to set for the difference property.
    */
    public function setDifference(?float $value): void {
        $this->getBackingStore()->set('difference', $value);
    }

    /**
     * Sets the lower property value. The lower bound of the true difference, at the level the Split's other figures share (a Resultis not one of the comparisons that level is divided over; with no other figure it is dividedover the paths compared with the first); absent while the interval has no width to give
     * @param float|null $value Value to set for the lower property.
    */
    public function setLower(?float $value): void {
        $this->getBackingStore()->set('lower', $value);
    }

    /**
     * Sets the path property value. The path compared with it
     * @param ComparedPath|null $value Value to set for the path property.
    */
    public function setPath(?ComparedPath $value): void {
        $this->getBackingStore()->set('path', $value);
    }

    /**
     * Sets the upper property value. The upper bound of the true difference, absent as `lower` is
     * @param float|null $value Value to set for the upper property.
    */
    public function setUpper(?float $value): void {
        $this->getBackingStore()->set('upper', $value);
    }

}
