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
 * Paid visits of one tagging that came without a `utm_id`
*/
class UntaggedPaidVisits implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new UntaggedPaidVisits and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UntaggedPaidVisits
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UntaggedPaidVisits {
        return new UntaggedPaidVisits();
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
     * Gets the campaign property value. `utm_campaign`, empty when the address had none
     * @return string|null
    */
    public function getCampaign(): ?string {
        $val = $this->getBackingStore()->get('campaign');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'campaign'");
    }

    /**
     * Gets the clickId property value. `gclid`, `msclkid` or `ttclid` when the ad's platform added that click ID, else empty
     * @return string|null
    */
    public function getClickId(): ?string {
        $val = $this->getBackingStore()->get('clickId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'clickId'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'campaign' => fn(ParseNode $n) => $o->setCampaign($n->getStringValue()),
            'clickId' => fn(ParseNode $n) => $o->setClickId($n->getStringValue()),
            'lastAt' => fn(ParseNode $n) => $o->setLastAt($n->getDateTimeValue()),
            'medium' => fn(ParseNode $n) => $o->setMedium($n->getStringValue()),
            'source' => fn(ParseNode $n) => $o->setSource($n->getStringValue()),
            'visits' => fn(ParseNode $n) => $o->setVisits($n->getIntegerValue()),
        ];
    }

    /**
     * Gets the lastAt property value. The lastAt property
     * @return DateTime|null
    */
    public function getLastAt(): ?DateTime {
        $val = $this->getBackingStore()->get('lastAt');
        if (is_null($val) || $val instanceof DateTime) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'lastAt'");
    }

    /**
     * Gets the medium property value. `utm_medium`, empty when the address had none
     * @return string|null
    */
    public function getMedium(): ?string {
        $val = $this->getBackingStore()->get('medium');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'medium'");
    }

    /**
     * Gets the source property value. `utm_source`, empty when the address had none
     * @return string|null
    */
    public function getSource(): ?string {
        $val = $this->getBackingStore()->get('source');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'source'");
    }

    /**
     * Gets the visits property value. The visits property
     * @return int|null
    */
    public function getVisits(): ?int {
        $val = $this->getBackingStore()->get('visits');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'visits'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeStringValue('campaign', $this->getCampaign());
        $writer->writeStringValue('clickId', $this->getClickId());
        $writer->writeDateTimeValue('lastAt', $this->getLastAt());
        $writer->writeStringValue('medium', $this->getMedium());
        $writer->writeStringValue('source', $this->getSource());
        $writer->writeIntegerValue('visits', $this->getVisits());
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
     * Sets the campaign property value. `utm_campaign`, empty when the address had none
     * @param string|null $value Value to set for the campaign property.
    */
    public function setCampaign(?string $value): void {
        $this->getBackingStore()->set('campaign', $value);
    }

    /**
     * Sets the clickId property value. `gclid`, `msclkid` or `ttclid` when the ad's platform added that click ID, else empty
     * @param string|null $value Value to set for the clickId property.
    */
    public function setClickId(?string $value): void {
        $this->getBackingStore()->set('clickId', $value);
    }

    /**
     * Sets the lastAt property value. The lastAt property
     * @param DateTime|null $value Value to set for the lastAt property.
    */
    public function setLastAt(?DateTime $value): void {
        $this->getBackingStore()->set('lastAt', $value);
    }

    /**
     * Sets the medium property value. `utm_medium`, empty when the address had none
     * @param string|null $value Value to set for the medium property.
    */
    public function setMedium(?string $value): void {
        $this->getBackingStore()->set('medium', $value);
    }

    /**
     * Sets the source property value. `utm_source`, empty when the address had none
     * @param string|null $value Value to set for the source property.
    */
    public function setSource(?string $value): void {
        $this->getBackingStore()->set('source', $value);
    }

    /**
     * Sets the visits property value. The visits property
     * @param int|null $value Value to set for the visits property.
    */
    public function setVisits(?int $value): void {
        $this->getBackingStore()->set('visits', $value);
    }

}
