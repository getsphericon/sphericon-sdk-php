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
 * Composed type wrapper for classes float, WorkspaceResultFigure_countingMember1
*/
class WorkspaceResultFigure_counting implements BackedModel, ComposedTypeWrapper, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WorkspaceResultFigure_counting and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkspaceResultFigure_counting
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkspaceResultFigure_counting {
        $result = new WorkspaceResultFigure_counting();
        if ($parseNode->getFloatValue() !== null) {
            $result->setFloat($parseNode->getFloatValue());
        } else {
            $result->setWorkspaceResultFigureCountingMember1(new WorkspaceResultFigure_countingMember1());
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
        if ($this->getWorkspaceResultFigureCountingMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWorkspaceResultFigureCountingMember1());
        }
        return [];
    }

    /**
     * Gets the float property value. Composed type representation for type float
     * @return float|null
    */
    public function getFloat(): ?float {
        $val = $this->getBackingStore()->get('float');
        if (is_null($val) || is_float($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'float'");
    }

    /**
     * Gets the WorkspaceResultFigure_countingMember1 property value. Composed type representation for type WorkspaceResultFigure_countingMember1
     * @return WorkspaceResultFigure_countingMember1|null
    */
    public function getWorkspaceResultFigureCountingMember1(): ?WorkspaceResultFigure_countingMember1 {
        $val = $this->getBackingStore()->get('workspaceResultFigure_countingMember1');
        if (is_null($val) || $val instanceof WorkspaceResultFigure_countingMember1) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'workspaceResultFigure_countingMember1'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getFloat() !== null) {
            $writer->writeFloatValue(null, $this->getFloat());
        } else {
            $writer->writeObjectValue(null, $this->getWorkspaceResultFigureCountingMember1());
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
     * Sets the float property value. Composed type representation for type float
     * @param float|null $value Value to set for the float property.
    */
    public function setFloat(?float $value): void {
        $this->getBackingStore()->set('float', $value);
    }

    /**
     * Sets the WorkspaceResultFigure_countingMember1 property value. Composed type representation for type WorkspaceResultFigure_countingMember1
     * @param WorkspaceResultFigure_countingMember1|null $value Value to set for the WorkspaceResultFigure_countingMember1 property.
    */
    public function setWorkspaceResultFigureCountingMember1(?WorkspaceResultFigure_countingMember1 $value): void {
        $this->getBackingStore()->set('workspaceResultFigure_countingMember1', $value);
    }

}
