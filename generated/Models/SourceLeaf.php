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
 * A test of the kind of the Contact's first or last source (ADR 0425)
*/
class SourceLeaf implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new SourceLeaf and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SourceLeaf
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SourceLeaf {
        return new SourceLeaf();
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
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(SourceLeaf_kind::class)),
            'position' => fn(ParseNode $n) => $o->setPosition($n->getEnumValue(SourcePosition::class)),
            'test' => fn(ParseNode $n) => $o->setTest($n->getObjectValue([SourceKindTest::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return SourceLeaf_kind|null
    */
    public function getKind(): ?SourceLeaf_kind {
        $val = $this->getBackingStore()->get('kind');
        if (is_null($val) || $val instanceof SourceLeaf_kind) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'kind'");
    }

    /**
     * Gets the position property value. The first source or the last
     * @return SourcePosition|null
    */
    public function getPosition(): ?SourcePosition {
        $val = $this->getBackingStore()->get('position');
        if (is_null($val) || $val instanceof SourcePosition) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'position'");
    }

    /**
     * Gets the test property value. What it asks of the source's kind
     * @return SourceKindTest|null
    */
    public function getTest(): ?SourceKindTest {
        $val = $this->getBackingStore()->get('test');
        if (is_null($val) || $val instanceof SourceKindTest) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'test'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeEnumValue('position', $this->getPosition());
        $writer->writeObjectValue('test', $this->getTest());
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
     * @param SourceLeaf_kind|null $value Value to set for the kind property.
    */
    public function setKind(?SourceLeaf_kind $value): void {
        $this->getBackingStore()->set('kind', $value);
    }

    /**
     * Sets the position property value. The first source or the last
     * @param SourcePosition|null $value Value to set for the position property.
    */
    public function setPosition(?SourcePosition $value): void {
        $this->getBackingStore()->set('position', $value);
    }

    /**
     * Sets the test property value. What it asks of the source's kind
     * @param SourceKindTest|null $value Value to set for the test property.
    */
    public function setTest(?SourceKindTest $value): void {
        $this->getBackingStore()->set('test', $value);
    }

}
