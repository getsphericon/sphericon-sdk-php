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

/**
 * One load of a CSV file of ad spend, which a member made in the app. A row is of the load that gave itlast, also when the values were the same, so a later file takes over the rows it has in common with anearlier one
*/
class AdSpendLoadResource implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new AdSpendLoadResource and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return AdSpendLoadResource
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): AdSpendLoadResource {
        return new AdSpendLoadResource();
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
     * Gets the createdAt property value. When the file was loaded
     * @return DateTime|null
    */
    public function getCreatedAt(): ?DateTime {
        $val = $this->getBackingStore()->get('createdAt');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'createdAt'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'createdAt' => fn(ParseNode $n) => $o->setCreatedAt($n->getDateTimeValue()),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'loadedBy' => fn(ParseNode $n) => $o->setLoadedBy($n->getObjectValue([AdSpendLoadResource_loadedBy::class, 'createFromDiscriminatorValue'])),
            'replacedRows' => fn(ParseNode $n) => $o->setReplacedRows($n->getIntegerValue()),
            'rowCount' => fn(ParseNode $n) => $o->setRowCount($n->getIntegerValue()),
            'rowsLeft' => fn(ParseNode $n) => $o->setRowsLeft($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the id property value. Unique identifier
     * @return string|null
    */
    public function getId(): ?string {
        $val = $this->getBackingStore()->get('id');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'id'");
    }

    /**
     * Gets the loadedBy property value. The name of the member who loaded the file; null once they left the workspace
     * @return AdSpendLoadResource_loadedBy|null
    */
    public function getLoadedBy(): ?AdSpendLoadResource_loadedBy {
        $val = $this->getBackingStore()->get('loadedBy');
        if (is_null($val) || $val instanceof AdSpendLoadResource_loadedBy) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'loadedBy'");
    }

    /**
     * Gets the replacedRows property value. How many of `rowsLeft` took the place of a row that was there before. An undo does not bring it back
     * @return int|null
    */
    public function getReplacedRows(): ?int {
        $val = $this->getBackingStore()->get('replacedRows');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'replacedRows'");
    }

    /**
     * Gets the rowCount property value. How many rows the file gave
     * @return int|null
    */
    public function getRowCount(): ?int {
        $val = $this->getBackingStore()->get('rowCount');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'rowCount'");
    }

    /**
     * Gets the rowsLeft property value. How many rows are still of this load: what an undo deletes
     * @return int|null
    */
    public function getRowsLeft(): ?int {
        $val = $this->getBackingStore()->get('rowsLeft');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'rowsLeft'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeDateTimeValue('createdAt', $this->getCreatedAt());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('loadedBy', $this->getLoadedBy());
        $writer->writeIntegerValue('replacedRows', $this->getReplacedRows());
        $writer->writeIntegerValue('rowCount', $this->getRowCount());
        $writer->writeIntegerValue('rowsLeft', $this->getRowsLeft());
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
     * Sets the createdAt property value. When the file was loaded
     * @param DateTime|null $value Value to set for the createdAt property.
    */
    public function setCreatedAt(?DateTime $value): void {
        $this->getBackingStore()->set('createdAt', $value);
    }

    /**
     * Sets the id property value. Unique identifier
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->getBackingStore()->set('id', $value);
    }

    /**
     * Sets the loadedBy property value. The name of the member who loaded the file; null once they left the workspace
     * @param AdSpendLoadResource_loadedBy|null $value Value to set for the loadedBy property.
    */
    public function setLoadedBy(?AdSpendLoadResource_loadedBy $value): void {
        $this->getBackingStore()->set('loadedBy', $value);
    }

    /**
     * Sets the replacedRows property value. How many of `rowsLeft` took the place of a row that was there before. An undo does not bring it back
     * @param int|null $value Value to set for the replacedRows property.
    */
    public function setReplacedRows(?int $value): void {
        $this->getBackingStore()->set('replacedRows', $value);
    }

    /**
     * Sets the rowCount property value. How many rows the file gave
     * @param int|null $value Value to set for the rowCount property.
    */
    public function setRowCount(?int $value): void {
        $this->getBackingStore()->set('rowCount', $value);
    }

    /**
     * Sets the rowsLeft property value. How many rows are still of this load: what an undo deletes
     * @param int|null $value Value to set for the rowsLeft property.
    */
    public function setRowsLeft(?int $value): void {
        $this->getBackingStore()->set('rowsLeft', $value);
    }

}
