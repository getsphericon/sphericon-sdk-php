<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\AdditionalDataHolder;
use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

class ConnectionFeatureCheck implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new ConnectionFeatureCheck and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ConnectionFeatureCheck
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ConnectionFeatureCheck {
        return new ConnectionFeatureCheck();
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
     * Gets the availability property value. Whether an account check found the account, a permission or a feature available.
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
     * Gets the capability property value. A capability an installed adapter offers.
     * @return ProviderCapability|null
    */
    public function getCapability(): ?ProviderCapability {
        $val = $this->getBackingStore()->get('capability');
        if (is_null($val) || $val instanceof ProviderCapability) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'capability'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'availability' => fn(ParseNode $n) => $o->setAvailability($n->getEnumValue(ConnectionCheckState::class)),
            'capability' => fn(ParseNode $n) => $o->setCapability($n->getEnumValue(ProviderCapability::class)),
            'foreignTables' => fn(ParseNode $n) => $o->setForeignTables($n->getCollectionOfEnumValues(WarehouseFeedTableName::class)),
            'hookState' => fn(ParseNode $n) => $o->setHookState($n->getEnumValue(ConnectionHookState::class)),
            'issue' => fn(ParseNode $n) => $o->setIssue($n->getEnumValue(ConnectionCheckIssue::class)),
            'missingRights' => function (ParseNode $n) {
                $val = $n->getCollectionOfPrimitiveValues();
                if (is_array($val)) {
                    TypeUtils::validateCollectionValues($val, 'string');
                }
                /** @var array<string>|null $val */
                $this->setMissingRights($val);
            },
            'setting' => fn(ParseNode $n) => $o->setSetting($n->getStringValue()),
        ];
    }

    /**
     * Gets the foreignTables property value. The tables of a Warehouse feed whose names are taken in the database by tables the feed did not make: it needs a database of its own. Present for a Warehouse feed only.
     * @return array<WarehouseFeedTableName>|null
    */
    public function getForeignTables(): ?array {
        $val = $this->getBackingStore()->get('foreignTables');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, WarehouseFeedTableName::class);
            /** @var array<WarehouseFeedTableName>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'foreignTables'");
    }

    /**
     * Gets the hookState property value. Present for delivery callbacks only.
     * @return ConnectionHookState|null
    */
    public function getHookState(): ?ConnectionHookState {
        $val = $this->getBackingStore()->get('hookState');
        if (is_null($val) || $val instanceof ConnectionHookState) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'hookState'");
    }

    /**
     * Gets the issue property value. Absent when the check found nothing in the feature's way.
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
     * Gets the missingRights property value. The rights the account lacks, as the service names them, such as `CREATE VIEW`; only beside `permissionDenied`, when known.
     * @return array<string>|null
    */
    public function getMissingRights(): ?array {
        $val = $this->getBackingStore()->get('missingRights');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, 'string');
            /** @var array<string>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'missingRights'");
    }

    /**
     * Gets the setting property value. The property of the account schema that is wrong; only beside `setupRequired`, when known.
     * @return string|null
    */
    public function getSetting(): ?string {
        $val = $this->getBackingStore()->get('setting');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'setting'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('availability', $this->getAvailability());
        $writer->writeEnumValue('capability', $this->getCapability());
        $writer->writeCollectionOfEnumValues('foreignTables', $this->getForeignTables());
        $writer->writeEnumValue('hookState', $this->getHookState());
        $writer->writeEnumValue('issue', $this->getIssue());
        $writer->writeCollectionOfPrimitiveValues('missingRights', $this->getMissingRights());
        $writer->writeStringValue('setting', $this->getSetting());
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
     * Sets the availability property value. Whether an account check found the account, a permission or a feature available.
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
     * Sets the capability property value. A capability an installed adapter offers.
     * @param ProviderCapability|null $value Value to set for the capability property.
    */
    public function setCapability(?ProviderCapability $value): void {
        $this->getBackingStore()->set('capability', $value);
    }

    /**
     * Sets the foreignTables property value. The tables of a Warehouse feed whose names are taken in the database by tables the feed did not make: it needs a database of its own. Present for a Warehouse feed only.
     * @param array<WarehouseFeedTableName>|null $value Value to set for the foreignTables property.
    */
    public function setForeignTables(?array $value): void {
        $this->getBackingStore()->set('foreignTables', $value);
    }

    /**
     * Sets the hookState property value. Present for delivery callbacks only.
     * @param ConnectionHookState|null $value Value to set for the hookState property.
    */
    public function setHookState(?ConnectionHookState $value): void {
        $this->getBackingStore()->set('hookState', $value);
    }

    /**
     * Sets the issue property value. Absent when the check found nothing in the feature's way.
     * @param ConnectionCheckIssue|null $value Value to set for the issue property.
    */
    public function setIssue(?ConnectionCheckIssue $value): void {
        $this->getBackingStore()->set('issue', $value);
    }

    /**
     * Sets the missingRights property value. The rights the account lacks, as the service names them, such as `CREATE VIEW`; only beside `permissionDenied`, when known.
     * @param array<string>|null $value Value to set for the missingRights property.
    */
    public function setMissingRights(?array $value): void {
        $this->getBackingStore()->set('missingRights', $value);
    }

    /**
     * Sets the setting property value. The property of the account schema that is wrong; only beside `setupRequired`, when known.
     * @param string|null $value Value to set for the setting property.
    */
    public function setSetting(?string $value): void {
        $this->getBackingStore()->set('setting', $value);
    }

}
