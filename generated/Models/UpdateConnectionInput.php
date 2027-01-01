<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * Update the Connection's name and Provider limit. Supplied settings are verified for the same Provider account before saving.
*/
class UpdateConnectionInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new UpdateConnectionInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateConnectionInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateConnectionInput {
        return new UpdateConnectionInput();
    }

    /**
     * Gets the authorization property value. Write-only account settings. Field names come from the installed Provider manifest.
     * @return ConnectionSettings|null
    */
    public function getAuthorization(): ?ConnectionSettings {
        $val = $this->getBackingStore()->get('authorization');
        if (is_null($val) || $val instanceof ConnectionSettings) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'authorization'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the countWonDeals property value. Count the deals won in this CRM from now on as Orders, which messages may then be credited with; one that leaves Won cancels its Order. False makes no more of them and removes none; omit to keep. True is refused for a Provider that reports no won deals
     * @return bool|null
    */
    public function getCountWonDeals(): ?bool {
        $val = $this->getBackingStore()->get('countWonDeals');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'countWonDeals'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'authorization' => fn(ParseNode $n) => $o->setAuthorization($n->getObjectValue([ConnectionSettings::class, 'createFromDiscriminatorValue'])),
            'countWonDeals' => fn(ParseNode $n) => $o->setCountWonDeals($n->getBooleanValue()),
            'maxPerDay' => fn(ParseNode $n) => $o->setMaxPerDay($n->getObjectValue([MaxPerDay::class, 'createFromDiscriminatorValue'])),
            'maxPerSecond' => fn(ParseNode $n) => $o->setMaxPerSecond($n->getObjectValue([MaxPerSecond::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
        ];
    }

    /**
     * Gets the maxPerDay property value. Provider limit: most messages per rolling 24 hours (1 to 100 000 000) for every Integration through the Connection together; null clears the limit, omit to keep
     * @return MaxPerDay|null
    */
    public function getMaxPerDay(): ?MaxPerDay {
        $val = $this->getBackingStore()->get('maxPerDay');
        if (is_null($val) || $val instanceof MaxPerDay) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'maxPerDay'");
    }

    /**
     * Gets the maxPerSecond property value. Provider limit: most messages per second (1 to 10 000) for every Integration through the Connection together; null clears the limit, omit to keep
     * @return MaxPerSecond|null
    */
    public function getMaxPerSecond(): ?MaxPerSecond {
        $val = $this->getBackingStore()->get('maxPerSecond');
        if (is_null($val) || $val instanceof MaxPerSecond) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'maxPerSecond'");
    }

    /**
     * Gets the name property value. Surrounding spaces are trimmed; a name empty then is refused (400)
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('authorization', $this->getAuthorization());
        $writer->writeBooleanValue('countWonDeals', $this->getCountWonDeals());
        $writer->writeObjectValue('maxPerDay', $this->getMaxPerDay());
        $writer->writeObjectValue('maxPerSecond', $this->getMaxPerSecond());
        $writer->writeStringValue('name', $this->getName());
    }

    /**
     * Sets the authorization property value. Write-only account settings. Field names come from the installed Provider manifest.
     * @param ConnectionSettings|null $value Value to set for the authorization property.
    */
    public function setAuthorization(?ConnectionSettings $value): void {
        $this->getBackingStore()->set('authorization', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the countWonDeals property value. Count the deals won in this CRM from now on as Orders, which messages may then be credited with; one that leaves Won cancels its Order. False makes no more of them and removes none; omit to keep. True is refused for a Provider that reports no won deals
     * @param bool|null $value Value to set for the countWonDeals property.
    */
    public function setCountWonDeals(?bool $value): void {
        $this->getBackingStore()->set('countWonDeals', $value);
    }

    /**
     * Sets the maxPerDay property value. Provider limit: most messages per rolling 24 hours (1 to 100 000 000) for every Integration through the Connection together; null clears the limit, omit to keep
     * @param MaxPerDay|null $value Value to set for the maxPerDay property.
    */
    public function setMaxPerDay(?MaxPerDay $value): void {
        $this->getBackingStore()->set('maxPerDay', $value);
    }

    /**
     * Sets the maxPerSecond property value. Provider limit: most messages per second (1 to 10 000) for every Integration through the Connection together; null clears the limit, omit to keep
     * @param MaxPerSecond|null $value Value to set for the maxPerSecond property.
    */
    public function setMaxPerSecond(?MaxPerSecond $value): void {
        $this->getBackingStore()->set('maxPerSecond', $value);
    }

    /**
     * Sets the name property value. Surrounding spaces are trimmed; a name empty then is refused (400)
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->getBackingStore()->set('name', $value);
    }

}
