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
 * The data of `whatsapp.confirmed` (ADR 0077)
*/
class WhatsappConfirmedWebhookData implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WhatsappConfirmedWebhookData and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsappConfirmedWebhookData
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsappConfirmedWebhookData {
        return new WhatsappConfirmedWebhookData();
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
     * Gets the brand property value. The brand the person agreed to hear from, on an imported Confirmation
     * @return WhatsappConfirmedWebhookData_brand|null
    */
    public function getBrand(): ?WhatsappConfirmedWebhookData_brand {
        $val = $this->getBackingStore()->get('brand');
        if (is_null($val) || $val instanceof WhatsappConfirmedWebhookData_brand) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'brand'");
    }

    /**
     * Gets the contactId property value. The contactId property
     * @return EntityId|null
    */
    public function getContactId(): ?EntityId {
        $val = $this->getBackingStore()->get('contactId');
        if (is_null($val) || $val instanceof EntityId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'contactId'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'brand' => fn(ParseNode $n) => $o->setBrand($n->getObjectValue([WhatsappConfirmedWebhookData_brand::class, 'createFromDiscriminatorValue'])),
            'contactId' => fn(ParseNode $n) => $o->setContactId($n->getObjectValue([EntityId::class, 'createFromDiscriminatorValue'])),
            'liftedRefusal' => fn(ParseNode $n) => $o->setLiftedRefusal($n->getObjectValue([WhatsappConfirmedWebhookData_liftedRefusal::class, 'createFromDiscriminatorValue'])),
            'phone' => fn(ParseNode $n) => $o->setPhone($n->getStringValue()),
            'provenance' => fn(ParseNode $n) => $o->setProvenance($n->getEnumValue(ConfirmationProvenance::class)),
            'source' => fn(ParseNode $n) => $o->setSource($n->getObjectValue([WhatsappConfirmedWebhookData_source::class, 'createFromDiscriminatorValue'])),
            'wording' => fn(ParseNode $n) => $o->setWording($n->getObjectValue([WhatsappConfirmedWebhookData_wording::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the liftedRefusal property value. Whether a keyword Confirmation also lifted a WhatsApp opt-out. Null for imported and earlier proof.
     * @return WhatsappConfirmedWebhookData_liftedRefusal|null
    */
    public function getLiftedRefusal(): ?WhatsappConfirmedWebhookData_liftedRefusal {
        $val = $this->getBackingStore()->get('liftedRefusal');
        if (is_null($val) || $val instanceof WhatsappConfirmedWebhookData_liftedRefusal) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'liftedRefusal'");
    }

    /**
     * Gets the phone property value. The confirmed number in E.164
     * @return string|null
    */
    public function getPhone(): ?string {
        $val = $this->getBackingStore()->get('phone');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'phone'");
    }

    /**
     * Gets the provenance property value. How a Confirmation was obtained, strongest first: a double opt-in (the person clicked the link), a keyword (the person texted START), imported (consent an API client or an import collected itself, with its evidence), grandfathered (a prior basis asserted when confirmed opt-in was turned on), carried (the email Confirmation of the Contact's previous address, which followed it to a new one; the weakest). A Confirmation is replaced only by a stronger one.
     * @return ConfirmationProvenance|null
    */
    public function getProvenance(): ?ConfirmationProvenance {
        $val = $this->getBackingStore()->get('provenance');
        if (is_null($val) || $val instanceof ConfirmationProvenance) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'provenance'");
    }

    /**
     * Gets the source property value. Where the consent was collected, on an imported Confirmation
     * @return WhatsappConfirmedWebhookData_source|null
    */
    public function getSource(): ?WhatsappConfirmedWebhookData_source {
        $val = $this->getBackingStore()->get('source');
        if (is_null($val) || $val instanceof WhatsappConfirmedWebhookData_source) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'source'");
    }

    /**
     * Gets the wording property value. The wording the person was shown, on an imported Confirmation
     * @return WhatsappConfirmedWebhookData_wording|null
    */
    public function getWording(): ?WhatsappConfirmedWebhookData_wording {
        $val = $this->getBackingStore()->get('wording');
        if (is_null($val) || $val instanceof WhatsappConfirmedWebhookData_wording) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'wording'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('brand', $this->getBrand());
        $writer->writeObjectValue('contactId', $this->getContactId());
        $writer->writeObjectValue('liftedRefusal', $this->getLiftedRefusal());
        $writer->writeStringValue('phone', $this->getPhone());
        $writer->writeEnumValue('provenance', $this->getProvenance());
        $writer->writeObjectValue('source', $this->getSource());
        $writer->writeObjectValue('wording', $this->getWording());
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
     * Sets the brand property value. The brand the person agreed to hear from, on an imported Confirmation
     * @param WhatsappConfirmedWebhookData_brand|null $value Value to set for the brand property.
    */
    public function setBrand(?WhatsappConfirmedWebhookData_brand $value): void {
        $this->getBackingStore()->set('brand', $value);
    }

    /**
     * Sets the contactId property value. The contactId property
     * @param EntityId|null $value Value to set for the contactId property.
    */
    public function setContactId(?EntityId $value): void {
        $this->getBackingStore()->set('contactId', $value);
    }

    /**
     * Sets the liftedRefusal property value. Whether a keyword Confirmation also lifted a WhatsApp opt-out. Null for imported and earlier proof.
     * @param WhatsappConfirmedWebhookData_liftedRefusal|null $value Value to set for the liftedRefusal property.
    */
    public function setLiftedRefusal(?WhatsappConfirmedWebhookData_liftedRefusal $value): void {
        $this->getBackingStore()->set('liftedRefusal', $value);
    }

    /**
     * Sets the phone property value. The confirmed number in E.164
     * @param string|null $value Value to set for the phone property.
    */
    public function setPhone(?string $value): void {
        $this->getBackingStore()->set('phone', $value);
    }

    /**
     * Sets the provenance property value. How a Confirmation was obtained, strongest first: a double opt-in (the person clicked the link), a keyword (the person texted START), imported (consent an API client or an import collected itself, with its evidence), grandfathered (a prior basis asserted when confirmed opt-in was turned on), carried (the email Confirmation of the Contact's previous address, which followed it to a new one; the weakest). A Confirmation is replaced only by a stronger one.
     * @param ConfirmationProvenance|null $value Value to set for the provenance property.
    */
    public function setProvenance(?ConfirmationProvenance $value): void {
        $this->getBackingStore()->set('provenance', $value);
    }

    /**
     * Sets the source property value. Where the consent was collected, on an imported Confirmation
     * @param WhatsappConfirmedWebhookData_source|null $value Value to set for the source property.
    */
    public function setSource(?WhatsappConfirmedWebhookData_source $value): void {
        $this->getBackingStore()->set('source', $value);
    }

    /**
     * Sets the wording property value. The wording the person was shown, on an imported Confirmation
     * @param WhatsappConfirmedWebhookData_wording|null $value Value to set for the wording property.
    */
    public function setWording(?WhatsappConfirmedWebhookData_wording $value): void {
        $this->getBackingStore()->set('wording', $value);
    }

}
