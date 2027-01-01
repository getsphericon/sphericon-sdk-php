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
 * What brought a contact to the site, or the lead it left in an ad platform's form. The campaign and the UTM parameters are as the address or the platform gave them, null when not given
*/
class ContactSource implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new ContactSource and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return ContactSource
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): ContactSource {
        return new ContactSource();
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
     * Gets the automationId property value. The automation, for the kind `message`
     * @return EntityId|null
    */
    public function getAutomationId(): ?EntityId {
        $val = $this->getBackingStore()->get('automationId');
        if (is_null($val) || $val instanceof EntityId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'automationId'");
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the broadcastId property value. The broadcast, for the kind `message`
     * @return EntityId|null
    */
    public function getBroadcastId(): ?EntityId {
        $val = $this->getBackingStore()->get('broadcastId');
        if (is_null($val) || $val instanceof EntityId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'broadcastId'");
    }

    /**
     * Gets the campaignId property value. The campaign's id: `utm_id` or the lead's
     * @return ContactSource_campaignId|null
    */
    public function getCampaignId(): ?ContactSource_campaignId {
        $val = $this->getBackingStore()->get('campaignId');
        if (is_null($val) || $val instanceof ContactSource_campaignId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'campaignId'");
    }

    /**
     * Gets the campaignName property value. The campaign's name: `utm_campaign` or the lead's
     * @return ContactSource_campaignName|null
    */
    public function getCampaignName(): ?ContactSource_campaignName {
        $val = $this->getBackingStore()->get('campaignName');
        if (is_null($val) || $val instanceof ContactSource_campaignName) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'campaignName'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'automationId' => fn(ParseNode $n) => $o->setAutomationId($n->getObjectValue([EntityId::class, 'createFromDiscriminatorValue'])),
            'broadcastId' => fn(ParseNode $n) => $o->setBroadcastId($n->getObjectValue([EntityId::class, 'createFromDiscriminatorValue'])),
            'campaignId' => fn(ParseNode $n) => $o->setCampaignId($n->getObjectValue([ContactSource_campaignId::class, 'createFromDiscriminatorValue'])),
            'campaignName' => fn(ParseNode $n) => $o->setCampaignName($n->getObjectValue([ContactSource_campaignName::class, 'createFromDiscriminatorValue'])),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(ContactSourceKind::class)),
            'occurredAt' => fn(ParseNode $n) => $o->setOccurredAt($n->getDateTimeValue()),
            'referrer' => fn(ParseNode $n) => $o->setReferrer($n->getObjectValue([ContactSource_referrer::class, 'createFromDiscriminatorValue'])),
            'utmContent' => fn(ParseNode $n) => $o->setUtmContent($n->getObjectValue([ContactSource_utmContent::class, 'createFromDiscriminatorValue'])),
            'utmMedium' => fn(ParseNode $n) => $o->setUtmMedium($n->getObjectValue([ContactSource_utmMedium::class, 'createFromDiscriminatorValue'])),
            'utmSource' => fn(ParseNode $n) => $o->setUtmSource($n->getObjectValue([ContactSource_utmSource::class, 'createFromDiscriminatorValue'])),
            'utmTerm' => fn(ParseNode $n) => $o->setUtmTerm($n->getObjectValue([ContactSource_utmTerm::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the kind property value. What it is
     * @return ContactSourceKind|null
    */
    public function getKind(): ?ContactSourceKind {
        $val = $this->getBackingStore()->get('kind');
        if (is_null($val) || $val instanceof ContactSourceKind) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'kind'");
    }

    /**
     * Gets the occurredAt property value. When the visit started or the lead was left
     * @return DateTime|null
    */
    public function getOccurredAt(): ?DateTime {
        $val = $this->getBackingStore()->get('occurredAt');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'occurredAt'");
    }

    /**
     * Gets the referrer property value. The page before the visit, without its query
     * @return ContactSource_referrer|null
    */
    public function getReferrer(): ?ContactSource_referrer {
        $val = $this->getBackingStore()->get('referrer');
        if (is_null($val) || $val instanceof ContactSource_referrer) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'referrer'");
    }

    /**
     * Gets the utmContent property value. `utm_content`
     * @return ContactSource_utmContent|null
    */
    public function getUtmContent(): ?ContactSource_utmContent {
        $val = $this->getBackingStore()->get('utmContent');
        if (is_null($val) || $val instanceof ContactSource_utmContent) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'utmContent'");
    }

    /**
     * Gets the utmMedium property value. `utm_medium`
     * @return ContactSource_utmMedium|null
    */
    public function getUtmMedium(): ?ContactSource_utmMedium {
        $val = $this->getBackingStore()->get('utmMedium');
        if (is_null($val) || $val instanceof ContactSource_utmMedium) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'utmMedium'");
    }

    /**
     * Gets the utmSource property value. `utm_source`
     * @return ContactSource_utmSource|null
    */
    public function getUtmSource(): ?ContactSource_utmSource {
        $val = $this->getBackingStore()->get('utmSource');
        if (is_null($val) || $val instanceof ContactSource_utmSource) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'utmSource'");
    }

    /**
     * Gets the utmTerm property value. `utm_term`
     * @return ContactSource_utmTerm|null
    */
    public function getUtmTerm(): ?ContactSource_utmTerm {
        $val = $this->getBackingStore()->get('utmTerm');
        if (is_null($val) || $val instanceof ContactSource_utmTerm) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'utmTerm'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('automationId', $this->getAutomationId());
        $writer->writeObjectValue('broadcastId', $this->getBroadcastId());
        $writer->writeObjectValue('campaignId', $this->getCampaignId());
        $writer->writeObjectValue('campaignName', $this->getCampaignName());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeDateTimeValue('occurredAt', $this->getOccurredAt());
        $writer->writeObjectValue('referrer', $this->getReferrer());
        $writer->writeObjectValue('utmContent', $this->getUtmContent());
        $writer->writeObjectValue('utmMedium', $this->getUtmMedium());
        $writer->writeObjectValue('utmSource', $this->getUtmSource());
        $writer->writeObjectValue('utmTerm', $this->getUtmTerm());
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
     * Sets the automationId property value. The automation, for the kind `message`
     * @param EntityId|null $value Value to set for the automationId property.
    */
    public function setAutomationId(?EntityId $value): void {
        $this->getBackingStore()->set('automationId', $value);
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the broadcastId property value. The broadcast, for the kind `message`
     * @param EntityId|null $value Value to set for the broadcastId property.
    */
    public function setBroadcastId(?EntityId $value): void {
        $this->getBackingStore()->set('broadcastId', $value);
    }

    /**
     * Sets the campaignId property value. The campaign's id: `utm_id` or the lead's
     * @param ContactSource_campaignId|null $value Value to set for the campaignId property.
    */
    public function setCampaignId(?ContactSource_campaignId $value): void {
        $this->getBackingStore()->set('campaignId', $value);
    }

    /**
     * Sets the campaignName property value. The campaign's name: `utm_campaign` or the lead's
     * @param ContactSource_campaignName|null $value Value to set for the campaignName property.
    */
    public function setCampaignName(?ContactSource_campaignName $value): void {
        $this->getBackingStore()->set('campaignName', $value);
    }

    /**
     * Sets the kind property value. What it is
     * @param ContactSourceKind|null $value Value to set for the kind property.
    */
    public function setKind(?ContactSourceKind $value): void {
        $this->getBackingStore()->set('kind', $value);
    }

    /**
     * Sets the occurredAt property value. When the visit started or the lead was left
     * @param DateTime|null $value Value to set for the occurredAt property.
    */
    public function setOccurredAt(?DateTime $value): void {
        $this->getBackingStore()->set('occurredAt', $value);
    }

    /**
     * Sets the referrer property value. The page before the visit, without its query
     * @param ContactSource_referrer|null $value Value to set for the referrer property.
    */
    public function setReferrer(?ContactSource_referrer $value): void {
        $this->getBackingStore()->set('referrer', $value);
    }

    /**
     * Sets the utmContent property value. `utm_content`
     * @param ContactSource_utmContent|null $value Value to set for the utmContent property.
    */
    public function setUtmContent(?ContactSource_utmContent $value): void {
        $this->getBackingStore()->set('utmContent', $value);
    }

    /**
     * Sets the utmMedium property value. `utm_medium`
     * @param ContactSource_utmMedium|null $value Value to set for the utmMedium property.
    */
    public function setUtmMedium(?ContactSource_utmMedium $value): void {
        $this->getBackingStore()->set('utmMedium', $value);
    }

    /**
     * Sets the utmSource property value. `utm_source`
     * @param ContactSource_utmSource|null $value Value to set for the utmSource property.
    */
    public function setUtmSource(?ContactSource_utmSource $value): void {
        $this->getBackingStore()->set('utmSource', $value);
    }

    /**
     * Sets the utmTerm property value. `utm_term`
     * @param ContactSource_utmTerm|null $value Value to set for the utmTerm property.
    */
    public function setUtmTerm(?ContactSource_utmTerm $value): void {
        $this->getBackingStore()->set('utmTerm', $value);
    }

}
