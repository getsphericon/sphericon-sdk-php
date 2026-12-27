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
 * Composed type wrapper for classes float, WorkspaceResultNamedFigure_countingMember1
*/
class WorkspaceResultNamedFigure_counting implements BackedModel, ComposedTypeWrapper, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WorkspaceResultNamedFigure_counting and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WorkspaceResultNamedFigure_counting
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WorkspaceResultNamedFigure_counting {
        $result = new WorkspaceResultNamedFigure_counting();
        if ($parseNode->getFloatValue() !== null) {
            $result->setFloat($parseNode->getFloatValue());
        } else {
            $result->setWorkspaceResultNamedFigureCountingMember1(new WorkspaceResultNamedFigure_countingMember1());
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
        if ($this->getWorkspaceResultNamedFigureCountingMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getWorkspaceResultNamedFigureCountingMember1());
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
     * Gets the WorkspaceResultNamedFigure_countingMember1 property value. Composed type representation for type WorkspaceResultNamedFigure_countingMember1
     * @return WorkspaceResultNamedFigure_countingMember1|null
    */
    public function getWorkspaceResultNamedFigureCountingMember1(): ?WorkspaceResultNamedFigure_countingMember1 {
        $val = $this->getBackingStore()->get('workspaceResultNamedFigure_countingMember1');
        if (is_null($val) || $val instanceof WorkspaceResultNamedFigure_countingMember1) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'workspaceResultNamedFigure_countingMember1'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getFloat() !== null) {
            $writer->writeFloatValue(null, $this->getFloat());
        } else {
            $writer->writeObjectValue(null, $this->getWorkspaceResultNamedFigureCountingMember1());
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
     * Sets the WorkspaceResultNamedFigure_countingMember1 property value. Composed type representation for type WorkspaceResultNamedFigure_countingMember1
     * @param WorkspaceResultNamedFigure_countingMember1|null $value Value to set for the WorkspaceResultNamedFigure_countingMember1 property.
    */
    public function setWorkspaceResultNamedFigureCountingMember1(?WorkspaceResultNamedFigure_countingMember1 $value): void {
        $this->getBackingStore()->set('workspaceResultNamedFigure_countingMember1', $value);
    }

}
