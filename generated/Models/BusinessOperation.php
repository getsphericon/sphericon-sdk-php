<?php

namespace Sphericon\Generated\Models;

use DateTime;
use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Safe diagnostic for one operation, in the order received.
*/
class BusinessOperation implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new BusinessOperation and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BusinessOperation
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BusinessOperation {
        return new BusinessOperation();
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
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(BusinessOperationKind::class)),
            'leftOut' => fn(ParseNode $n) => $o->setLeftOut($n->getCollectionOfEnumValues(BusinessOperationLeftOut::class)),
            'outcome' => fn(ParseNode $n) => $o->setOutcome($n->getEnumValue(BusinessOperationOutcome::class)),
            'propertiesAsOf' => fn(ParseNode $n) => $o->setPropertiesAsOf($n->getDateTimeValue()),
            'reason' => fn(ParseNode $n) => $o->setReason($n->getStringValue()),
        ];
    }

    /**
     * Gets the kind property value. The kind property
     * @return BusinessOperationKind|null
    */
    public function getKind(): ?BusinessOperationKind {
        $val = $this->getBackingStore()->get('kind');
        if (is_null($val) || $val instanceof BusinessOperationKind) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'kind'");
    }

    /**
     * Gets the leftOut property value. The names of what the claim of a person left out, never their values; only an accepted operation that left something out has them.
     * @return array<BusinessOperationLeftOut>|null
    */
    public function getLeftOut(): ?array {
        $val = $this->getBackingStore()->get('leftOut');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, BusinessOperationLeftOut::class);
            /** @var array<BusinessOperationLeftOut>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'leftOut'");
    }

    /**
     * Gets the outcome property value. The outcome property
     * @return BusinessOperationOutcome|null
    */
    public function getOutcome(): ?BusinessOperationOutcome {
        $val = $this->getBackingStore()->get('outcome');
        if (is_null($val) || $val instanceof BusinessOperationOutcome) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'outcome'");
    }

    /**
     * Gets the propertiesAsOf property value. When the current object properties were read. Absent for stored occurrence facts.
     * @return DateTime|null
    */
    public function getPropertiesAsOf(): ?DateTime {
        $val = $this->getBackingStore()->get('propertiesAsOf');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'propertiesAsOf'");
    }

    /**
     * Gets the reason property value. A safe reason code for an ignored operation.
     * @return string|null
    */
    public function getReason(): ?string {
        $val = $this->getBackingStore()->get('reason');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'reason'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeCollectionOfEnumValues('leftOut', $this->getLeftOut());
        $writer->writeEnumValue('outcome', $this->getOutcome());
        $writer->writeDateTimeValue('propertiesAsOf', $this->getPropertiesAsOf());
        $writer->writeStringValue('reason', $this->getReason());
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
     * @param BusinessOperationKind|null $value Value to set for the kind property.
    */
    public function setKind(?BusinessOperationKind $value): void {
        $this->getBackingStore()->set('kind', $value);
    }

    /**
     * Sets the leftOut property value. The names of what the claim of a person left out, never their values; only an accepted operation that left something out has them.
     * @param array<BusinessOperationLeftOut>|null $value Value to set for the leftOut property.
    */
    public function setLeftOut(?array $value): void {
        $this->getBackingStore()->set('leftOut', $value);
    }

    /**
     * Sets the outcome property value. The outcome property
     * @param BusinessOperationOutcome|null $value Value to set for the outcome property.
    */
    public function setOutcome(?BusinessOperationOutcome $value): void {
        $this->getBackingStore()->set('outcome', $value);
    }

    /**
     * Sets the propertiesAsOf property value. When the current object properties were read. Absent for stored occurrence facts.
     * @param DateTime|null $value Value to set for the propertiesAsOf property.
    */
    public function setPropertiesAsOf(?DateTime $value): void {
        $this->getBackingStore()->set('propertiesAsOf', $value);
    }

    /**
     * Sets the reason property value. A safe reason code for an ignored operation.
     * @param string|null $value Value to set for the reason property.
    */
    public function setReason(?string $value): void {
        $this->getBackingStore()->set('reason', $value);
    }

}
