<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\ComposedTypeWrapper;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * Composed type wrapper for classes PresenceTestInput, SourceKindStateTestInput
*/
class SourceKindTestInput implements BackedModel, ComposedTypeWrapper, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new SourceKindTestInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SourceKindTestInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SourceKindTestInput {
        $result = new SourceKindTestInput();
        $mappingValueNode = $parseNode->getChildNode("kind");
        if ($mappingValueNode !== null) {
            $mappingValue = $mappingValueNode->getStringValue();
            if ('presence' === $mappingValue) {
                $result->setPresenceTestInput(new PresenceTestInput());
            } else if ('text' === $mappingValue) {
                $result->setSourceKindStateTestInput(new SourceKindStateTestInput());
            }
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
        if ($this->getPresenceTestInput() !== null) {
            return $this->getPresenceTestInput()->getFieldDeserializers();
        } else if ($this->getSourceKindStateTestInput() !== null) {
            return $this->getSourceKindStateTestInput()->getFieldDeserializers();
        }
        return [];
    }

    /**
     * Gets the PresenceTestInput property value. Composed type representation for type PresenceTestInput
     * @return PresenceTestInput|null
    */
    public function getPresenceTestInput(): ?PresenceTestInput {
        $val = $this->getBackingStore()->get('presenceTestInput');
        if (is_null($val) || $val instanceof PresenceTestInput) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'presenceTestInput'");
    }

    /**
     * Gets the SourceKindStateTestInput property value. Composed type representation for type SourceKindStateTestInput
     * @return SourceKindStateTestInput|null
    */
    public function getSourceKindStateTestInput(): ?SourceKindStateTestInput {
        $val = $this->getBackingStore()->get('sourceKindStateTestInput');
        if (is_null($val) || $val instanceof SourceKindStateTestInput) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'sourceKindStateTestInput'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getPresenceTestInput() !== null) {
            $writer->writeObjectValue(null, $this->getPresenceTestInput());
        } else if ($this->getSourceKindStateTestInput() !== null) {
            $writer->writeObjectValue(null, $this->getSourceKindStateTestInput());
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
     * Sets the PresenceTestInput property value. Composed type representation for type PresenceTestInput
     * @param PresenceTestInput|null $value Value to set for the PresenceTestInput property.
    */
    public function setPresenceTestInput(?PresenceTestInput $value): void {
        $this->getBackingStore()->set('presenceTestInput', $value);
    }

    /**
     * Sets the SourceKindStateTestInput property value. Composed type representation for type SourceKindStateTestInput
     * @param SourceKindStateTestInput|null $value Value to set for the SourceKindStateTestInput property.
    */
    public function setSourceKindStateTestInput(?SourceKindStateTestInput $value): void {
        $this->getBackingStore()->set('sourceKindStateTestInput', $value);
    }

}
