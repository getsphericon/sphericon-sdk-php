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
 * A test of the kind of a Contact's source. eq holds where the source is of the kind `value`,neq where it is of another one. An unknown source (the Contact has none) fails both, so only thenegation of a group holds for it; a `direct` source is a kind like any other.
*/
class SourceKindStateTest implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new SourceKindStateTest and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SourceKindStateTest
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SourceKindStateTest {
        return new SourceKindStateTest();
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
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(SourceKindStateTest_kind::class)),
            'operator' => fn(ParseNode $n) => $o->setOperator($n->getEnumValue(StateOperator::class)),
            'value' => fn(ParseNode $n) => $o->setValue($n->getEnumValue(ContactSourceKind::class)),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return SourceKindStateTest_kind|null
    */
    public function getKind(): ?SourceKindStateTest_kind {
        $val = $this->getBackingStore()->get('kind');
        if (is_null($val) || $val instanceof SourceKindStateTest_kind) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'kind'");
    }

    /**
     * Gets the operator property value. Whether the kind is the value, or another
     * @return StateOperator|null
    */
    public function getOperator(): ?StateOperator {
        $val = $this->getBackingStore()->get('operator');
        if (is_null($val) || $val instanceof StateOperator) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'operator'");
    }

    /**
     * Gets the value property value. The kind compared with
     * @return ContactSourceKind|null
    */
    public function getValue(): ?ContactSourceKind {
        $val = $this->getBackingStore()->get('value');
        if (is_null($val) || $val instanceof ContactSourceKind) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'value'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeEnumValue('operator', $this->getOperator());
        $writer->writeEnumValue('value', $this->getValue());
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
     * Sets the kind property value. The kind property
     * @param SourceKindStateTest_kind|null $value Value to set for the kind property.
    */
    public function setKind(?SourceKindStateTest_kind $value): void {
        $this->getBackingStore()->set('kind', $value);
    }

    /**
     * Sets the operator property value. Whether the kind is the value, or another
     * @param StateOperator|null $value Value to set for the operator property.
    */
    public function setOperator(?StateOperator $value): void {
        $this->getBackingStore()->set('operator', $value);
    }

    /**
     * Sets the value property value. The kind compared with
     * @param ContactSourceKind|null $value Value to set for the value property.
    */
    public function setValue(?ContactSourceKind $value): void {
        $this->getBackingStore()->set('value', $value);
    }

}
