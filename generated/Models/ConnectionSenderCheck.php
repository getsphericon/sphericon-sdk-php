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
 * What a check found of one sender of the account
*/
class ConnectionSenderCheck implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new ConnectionSenderCheck and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConnectionSenderCheck
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConnectionSenderCheck {
        return new ConnectionSenderCheck();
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
     * Gets the availability property value. Whether the sender can send: `unavailable` for a number that is not connected, or one the Provider refuses
     * @return ConnectionCheckState|null
    */
    public function getAvailability(): ?ConnectionCheckState {
        $val = $this->getBackingStore()->get('availability');
        if (is_null($val) || $val instanceof ConnectionCheckState) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'availability'");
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
            'availability' => fn(ParseNode $n) => $o->setAvailability($n->getEnumValue(ConnectionCheckState::class)),
            'integrationId' => fn(ParseNode $n) => $o->setIntegrationId($n->getStringValue()),
            'issue' => fn(ParseNode $n) => $o->setIssue($n->getEnumValue(ConnectionCheckIssue::class)),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'perDay' => fn(ParseNode $n) => $o->setPerDay($n->getObjectValue([ConnectionSenderCheck_perDay::class, 'createFromDiscriminatorValue'])),
            'perSecond' => fn(ParseNode $n) => $o->setPerSecond($n->getObjectValue([ConnectionSenderCheck_perSecond::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the integrationId property value. An id: a decimal string
     * @return string|null
    */
    public function getIntegrationId(): ?string {
        $val = $this->getBackingStore()->get('integrationId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'integrationId'");
    }

    /**
     * Gets the issue property value. Why it cannot, when the Provider says
     * @return ConnectionCheckIssue|null
    */
    public function getIssue(): ?ConnectionCheckIssue {
        $val = $this->getBackingStore()->get('issue');
        if (is_null($val) || $val instanceof ConnectionCheckIssue) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'issue'");
    }

    /**
     * Gets the name property value. The Integration's name
     * @return string|null
    */
    public function getName(): ?string {
        $val = $this->getBackingStore()->get('name');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'name'");
    }

    /**
     * Gets the perDay property value. The recipients a day the Provider allows the account this sender belongs to; null when it reports none
     * @return ConnectionSenderCheck_perDay|null
    */
    public function getPerDay(): ?ConnectionSenderCheck_perDay {
        $val = $this->getBackingStore()->get('perDay');
        if (is_null($val) || $val instanceof ConnectionSenderCheck_perDay) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'perDay'");
    }

    /**
     * Gets the perSecond property value. The messages a second the Provider takes through this sender; null when it reports none
     * @return ConnectionSenderCheck_perSecond|null
    */
    public function getPerSecond(): ?ConnectionSenderCheck_perSecond {
        $val = $this->getBackingStore()->get('perSecond');
        if (is_null($val) || $val instanceof ConnectionSenderCheck_perSecond) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'perSecond'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('availability', $this->getAvailability());
        $writer->writeStringValue('integrationId', $this->getIntegrationId());
        $writer->writeEnumValue('issue', $this->getIssue());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeObjectValue('perDay', $this->getPerDay());
        $writer->writeObjectValue('perSecond', $this->getPerSecond());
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
     * Sets the availability property value. Whether the sender can send: `unavailable` for a number that is not connected, or one the Provider refuses
     * @param ConnectionCheckState|null $value Value to set for the availability property.
    */
    public function setAvailability(?ConnectionCheckState $value): void {
        $this->getBackingStore()->set('availability', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the integrationId property value. An id: a decimal string
     * @param string|null $value Value to set for the integrationId property.
    */
    public function setIntegrationId(?string $value): void {
        $this->getBackingStore()->set('integrationId', $value);
    }

    /**
     * Sets the issue property value. Why it cannot, when the Provider says
     * @param ConnectionCheckIssue|null $value Value to set for the issue property.
    */
    public function setIssue(?ConnectionCheckIssue $value): void {
        $this->getBackingStore()->set('issue', $value);
    }

    /**
     * Sets the name property value. The Integration's name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->getBackingStore()->set('name', $value);
    }

    /**
     * Sets the perDay property value. The recipients a day the Provider allows the account this sender belongs to; null when it reports none
     * @param ConnectionSenderCheck_perDay|null $value Value to set for the perDay property.
    */
    public function setPerDay(?ConnectionSenderCheck_perDay $value): void {
        $this->getBackingStore()->set('perDay', $value);
    }

    /**
     * Sets the perSecond property value. The messages a second the Provider takes through this sender; null when it reports none
     * @param ConnectionSenderCheck_perSecond|null $value Value to set for the perSecond property.
    */
    public function setPerSecond(?ConnectionSenderCheck_perSecond $value): void {
        $this->getBackingStore()->set('perSecond', $value);
    }

}
