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
 * Composed type wrapper for classes PresenceTest, SourceKindStateTest
*/
class SourceKindTest implements BackedModel, ComposedTypeWrapper, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new SourceKindTest and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SourceKindTest
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SourceKindTest {
        $result = new SourceKindTest();
        $mappingValueNode = $parseNode->getChildNode("kind");
        if ($mappingValueNode !== null) {
            $mappingValue = $mappingValueNode->getStringValue();
            if ('presence' === $mappingValue) {
                $result->setPresenceTest(new PresenceTest());
            } else if ('text' === $mappingValue) {
                $result->setSourceKindStateTest(new SourceKindStateTest());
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
        if ($this->getPresenceTest() !== null) {
            return $this->getPresenceTest()->getFieldDeserializers();
        } else if ($this->getSourceKindStateTest() !== null) {
            return $this->getSourceKindStateTest()->getFieldDeserializers();
        }
        return [];
    }

    /**
     * Gets the PresenceTest property value. Composed type representation for type PresenceTest
     * @return PresenceTest|null
    */
    public function getPresenceTest(): ?PresenceTest {
        $val = $this->getBackingStore()->get('presenceTest');
        if (is_null($val) || $val instanceof PresenceTest) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'presenceTest'");
    }

    /**
     * Gets the SourceKindStateTest property value. Composed type representation for type SourceKindStateTest
     * @return SourceKindStateTest|null
    */
    public function getSourceKindStateTest(): ?SourceKindStateTest {
        $val = $this->getBackingStore()->get('sourceKindStateTest');
        if (is_null($val) || $val instanceof SourceKindStateTest) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'sourceKindStateTest'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getPresenceTest() !== null) {
            $writer->writeObjectValue(null, $this->getPresenceTest());
        } else if ($this->getSourceKindStateTest() !== null) {
            $writer->writeObjectValue(null, $this->getSourceKindStateTest());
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
     * Sets the PresenceTest property value. Composed type representation for type PresenceTest
     * @param PresenceTest|null $value Value to set for the PresenceTest property.
    */
    public function setPresenceTest(?PresenceTest $value): void {
        $this->getBackingStore()->set('presenceTest', $value);
    }

    /**
     * Sets the SourceKindStateTest property value. Composed type representation for type SourceKindStateTest
     * @param SourceKindStateTest|null $value Value to set for the SourceKindStateTest property.
    */
    public function setSourceKindStateTest(?SourceKindStateTest $value): void {
        $this->getBackingStore()->set('sourceKindStateTest', $value);
    }

}
