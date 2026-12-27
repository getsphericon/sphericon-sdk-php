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
 * Composed type wrapper for classes AutomationWorkspaceResult_countingMember1, float
*/
class AutomationWorkspaceResult_counting implements BackedModel, ComposedTypeWrapper, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AutomationWorkspaceResult_counting and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AutomationWorkspaceResult_counting
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AutomationWorkspaceResult_counting {
        $result = new AutomationWorkspaceResult_counting();
        if ($parseNode->getFloatValue() !== null) {
            $result->setFloat($parseNode->getFloatValue());
        } else {
            $result->setAutomationWorkspaceResultCountingMember1(new AutomationWorkspaceResult_countingMember1());
        }
        return $result;
    }

    /**
     * Gets the AutomationWorkspaceResult_countingMember1 property value. Composed type representation for type AutomationWorkspaceResult_countingMember1
     * @return AutomationWorkspaceResult_countingMember1|null
    */
    public function getAutomationWorkspaceResultCountingMember1(): ?AutomationWorkspaceResult_countingMember1 {
        $val = $this->getBackingStore()->get('automationWorkspaceResult_countingMember1');
        if (is_null($val) || $val instanceof AutomationWorkspaceResult_countingMember1) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'automationWorkspaceResult_countingMember1'");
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
        if ($this->getAutomationWorkspaceResultCountingMember1() !== null) {
            return ParseNodeHelper::mergeDeserializersForIntersectionWrapper($this->getAutomationWorkspaceResultCountingMember1());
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        if ($this->getFloat() !== null) {
            $writer->writeFloatValue(null, $this->getFloat());
        } else {
            $writer->writeObjectValue(null, $this->getAutomationWorkspaceResultCountingMember1());
        }
    }

    /**
     * Sets the AutomationWorkspaceResult_countingMember1 property value. Composed type representation for type AutomationWorkspaceResult_countingMember1
     * @param AutomationWorkspaceResult_countingMember1|null $value Value to set for the AutomationWorkspaceResult_countingMember1 property.
    */
    public function setAutomationWorkspaceResultCountingMember1(?AutomationWorkspaceResult_countingMember1 $value): void {
        $this->getBackingStore()->set('automationWorkspaceResult_countingMember1', $value);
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

}
