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
 * A test of one detail of the Contact's first or last source. A text test compares as on a Contactattribute. A detail the source does not give, and every detail of an unknown source, is a missingvalue: it fails every text test, `neq` included, and holds for `notSet`. `referrer` is the pagebefore the visit as the source keeps it: scheme, host and path, such as`https://news.example.com/post`.
*/
class SourceDetailLeaf implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new SourceDetailLeaf and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return SourceDetailLeaf
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): SourceDetailLeaf {
        return new SourceDetailLeaf();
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
     * Gets the detail property value. The detail tested
     * @return SourceDetail|null
    */
    public function getDetail(): ?SourceDetail {
        $val = $this->getBackingStore()->get('detail');
        if (is_null($val) || $val instanceof SourceDetail) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'detail'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'detail' => fn(ParseNode $n) => $o->setDetail($n->getEnumValue(SourceDetail::class)),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(SourceDetailLeaf_kind::class)),
            'position' => fn(ParseNode $n) => $o->setPosition($n->getEnumValue(SourcePosition::class)),
            'test' => fn(ParseNode $n) => $o->setTest($n->getObjectValue([AttributeTest::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return SourceDetailLeaf_kind|null
    */
    public function getKind(): ?SourceDetailLeaf_kind {
        $val = $this->getBackingStore()->get('kind');
        if (is_null($val) || $val instanceof SourceDetailLeaf_kind) {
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
     * Gets the test property value. What it asks of the detail
     * @return AttributeTest|null
    */
    public function getTest(): ?AttributeTest {
        $val = $this->getBackingStore()->get('test');
        if (is_null($val) || $val instanceof AttributeTest) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'test'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('detail', $this->getDetail());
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
     * Sets the detail property value. The detail tested
     * @param SourceDetail|null $value Value to set for the detail property.
    */
    public function setDetail(?SourceDetail $value): void {
        $this->getBackingStore()->set('detail', $value);
    }

    /**
     * Sets the kind property value. The kind property
     * @param SourceDetailLeaf_kind|null $value Value to set for the kind property.
    */
    public function setKind(?SourceDetailLeaf_kind $value): void {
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
     * Sets the test property value. What it asks of the detail
     * @param AttributeTest|null $value Value to set for the test property.
    */
    public function setTest(?AttributeTest $value): void {
        $this->getBackingStore()->set('test', $value);
    }

}
