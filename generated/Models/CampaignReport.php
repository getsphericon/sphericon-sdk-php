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

/**
 * What each campaign cost and brought. The two rows of no campaign come first, when anythingcame to them, then the campaigns, the most spent first
*/
class CampaignReport implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new CampaignReport and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CampaignReport
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CampaignReport {
        return new CampaignReport();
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
     * Gets the adWindowDays property value. How many days before an Order its source may be
     * @return int|null
    */
    public function getAdWindowDays(): ?int {
        $val = $this->getBackingStore()->get('adWindowDays');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'adWindowDays'");
    }

    /**
     * Gets the allVisitsRead property value. False when the visits of the period, or its leads, name more than 10,000 campaigns: only the most visited ofthem have a row then, and no campaign is told to have no visits
     * @return bool|null
    */
    public function getAllVisitsRead(): ?bool {
        $val = $this->getBackingStore()->get('allVisitsRead');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'allVisitsRead'");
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
            'adWindowDays' => fn(ParseNode $n) => $o->setAdWindowDays($n->getIntegerValue()),
            'allVisitsRead' => fn(ParseNode $n) => $o->setAllVisitsRead($n->getBooleanValue()),
            'items' => fn(ParseNode $n) => $o->setItems($n->getCollectionOfObjectValues([CampaignRow::class, 'createFromDiscriminatorValue'])),
            'otherCurrencyOrders' => fn(ParseNode $n) => $o->setOtherCurrencyOrders($n->getCollectionOfObjectValues([CampaignOrdersInCurrency::class, 'createFromDiscriminatorValue'])),
            'overlappingCampaigns' => fn(ParseNode $n) => $o->setOverlappingCampaigns($n->getIntegerValue()),
            'period' => fn(ParseNode $n) => $o->setPeriod($n->getObjectValue([AnalyticsDays::class, 'createFromDiscriminatorValue'])),
            'reportingCurrency' => fn(ParseNode $n) => $o->setReportingCurrency($n->getObjectValue([CurrencyCode::class, 'createFromDiscriminatorValue'])),
            'total' => fn(ParseNode $n) => $o->setTotal($n->getObjectValue([CampaignFigures::class, 'createFromDiscriminatorValue'])),
            'totalItems' => fn(ParseNode $n) => $o->setTotalItems($n->getIntegerValue()),
            'totalPages' => fn(ParseNode $n) => $o->setTotalPages($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the items property value. The items of the page, in the order of the list
     * @return array<CampaignRow>|null
    */
    public function getItems(): ?array {
        $val = $this->getBackingStore()->get('items');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, CampaignRow::class);
            /** @var array<CampaignRow>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'items'");
    }

    /**
     * Gets the otherCurrencyOrders property value. Orders placed in the period in another currency, in no figure
     * @return array<CampaignOrdersInCurrency>|null
    */
    public function getOtherCurrencyOrders(): ?array {
        $val = $this->getBackingStore()->get('otherCurrencyOrders');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, CampaignOrdersInCurrency::class);
            /** @var array<CampaignOrdersInCurrency>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'otherCurrencyOrders'");
    }

    /**
     * Gets the overlappingCampaigns property value. How many campaigns have an `overlap`
     * @return int|null
    */
    public function getOverlappingCampaigns(): ?int {
        $val = $this->getBackingStore()->get('overlappingCampaigns');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'overlappingCampaigns'");
    }

    /**
     * Gets the period property value. The period asked for
     * @return AnalyticsDays|null
    */
    public function getPeriod(): ?AnalyticsDays {
        $val = $this->getBackingStore()->get('period');
        if (is_null($val) || $val instanceof AnalyticsDays) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'period'");
    }

    /**
     * Gets the reportingCurrency property value. The currency of every `revenue`; null until the first Order or an owner or admin sets it
     * @return CurrencyCode|null
    */
    public function getReportingCurrency(): ?CurrencyCode {
        $val = $this->getBackingStore()->get('reportingCurrency');
        if (is_null($val) || $val instanceof CurrencyCode) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'reportingCurrency'");
    }

    /**
     * Gets the total property value. The rows of every page together, each Order once
     * @return CampaignFigures|null
    */
    public function getTotal(): ?CampaignFigures {
        $val = $this->getBackingStore()->get('total');
        if (is_null($val) || $val instanceof CampaignFigures) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'total'");
    }

    /**
     * Gets the totalItems property value. How many items the whole list holds, whatever the page
     * @return int|null
    */
    public function getTotalItems(): ?int {
        $val = $this->getBackingStore()->get('totalItems');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'totalItems'");
    }

    /**
     * Gets the totalPages property value. How many pages the list holds at this `pageSize`; 0 for an empty list
     * @return int|null
    */
    public function getTotalPages(): ?int {
        $val = $this->getBackingStore()->get('totalPages');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'totalPages'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('adWindowDays', $this->getAdWindowDays());
        $writer->writeBooleanValue('allVisitsRead', $this->getAllVisitsRead());
        $writer->writeCollectionOfObjectValues('items', $this->getItems());
        $writer->writeCollectionOfObjectValues('otherCurrencyOrders', $this->getOtherCurrencyOrders());
        $writer->writeIntegerValue('overlappingCampaigns', $this->getOverlappingCampaigns());
        $writer->writeObjectValue('period', $this->getPeriod());
        $writer->writeObjectValue('reportingCurrency', $this->getReportingCurrency());
        $writer->writeObjectValue('total', $this->getTotal());
        $writer->writeIntegerValue('totalItems', $this->getTotalItems());
        $writer->writeIntegerValue('totalPages', $this->getTotalPages());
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
     * Sets the adWindowDays property value. How many days before an Order its source may be
     * @param int|null $value Value to set for the adWindowDays property.
    */
    public function setAdWindowDays(?int $value): void {
        $this->getBackingStore()->set('adWindowDays', $value);
    }

    /**
     * Sets the allVisitsRead property value. False when the visits of the period, or its leads, name more than 10,000 campaigns: only the most visited ofthem have a row then, and no campaign is told to have no visits
     * @param bool|null $value Value to set for the allVisitsRead property.
    */
    public function setAllVisitsRead(?bool $value): void {
        $this->getBackingStore()->set('allVisitsRead', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the items property value. The items of the page, in the order of the list
     * @param array<CampaignRow>|null $value Value to set for the items property.
    */
    public function setItems(?array $value): void {
        $this->getBackingStore()->set('items', $value);
    }

    /**
     * Sets the otherCurrencyOrders property value. Orders placed in the period in another currency, in no figure
     * @param array<CampaignOrdersInCurrency>|null $value Value to set for the otherCurrencyOrders property.
    */
    public function setOtherCurrencyOrders(?array $value): void {
        $this->getBackingStore()->set('otherCurrencyOrders', $value);
    }

    /**
     * Sets the overlappingCampaigns property value. How many campaigns have an `overlap`
     * @param int|null $value Value to set for the overlappingCampaigns property.
    */
    public function setOverlappingCampaigns(?int $value): void {
        $this->getBackingStore()->set('overlappingCampaigns', $value);
    }

    /**
     * Sets the period property value. The period asked for
     * @param AnalyticsDays|null $value Value to set for the period property.
    */
    public function setPeriod(?AnalyticsDays $value): void {
        $this->getBackingStore()->set('period', $value);
    }

    /**
     * Sets the reportingCurrency property value. The currency of every `revenue`; null until the first Order or an owner or admin sets it
     * @param CurrencyCode|null $value Value to set for the reportingCurrency property.
    */
    public function setReportingCurrency(?CurrencyCode $value): void {
        $this->getBackingStore()->set('reportingCurrency', $value);
    }

    /**
     * Sets the total property value. The rows of every page together, each Order once
     * @param CampaignFigures|null $value Value to set for the total property.
    */
    public function setTotal(?CampaignFigures $value): void {
        $this->getBackingStore()->set('total', $value);
    }

    /**
     * Sets the totalItems property value. How many items the whole list holds, whatever the page
     * @param int|null $value Value to set for the totalItems property.
    */
    public function setTotalItems(?int $value): void {
        $this->getBackingStore()->set('totalItems', $value);
    }

    /**
     * Sets the totalPages property value. How many pages the list holds at this `pageSize`; 0 for an empty list
     * @param int|null $value Value to set for the totalPages property.
    */
    public function setTotalPages(?int $value): void {
        $this->getBackingStore()->set('totalPages', $value);
    }

}
