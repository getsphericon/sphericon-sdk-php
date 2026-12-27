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
 * One button of a template
*/
class WhatsAppTemplateButton implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new WhatsAppTemplateButton and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return WhatsAppTemplateButton
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): WhatsAppTemplateButton {
        return new WhatsAppTemplateButton();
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
     * Gets the breaksUnsubscribeLink property value. Whether `{{ unsubscribe_url }}` in the suffix would make a broken link, which Schedule and Publish refuse: the button's URL is on the tracking domain and is not the start of the unsubscribe link. With this and `opensUnsubscribeLink` both false the whole link is added to the button's URL
     * @return bool|null
    */
    public function getBreaksUnsubscribeLink(): ?bool {
        $val = $this->getBackingStore()->get('breaksUnsubscribeLink');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'breaksUnsubscribeLink'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'breaksUnsubscribeLink' => fn(ParseNode $n) => $o->setBreaksUnsubscribeLink($n->getBooleanValue()),
            'index' => fn(ParseNode $n) => $o->setIndex($n->getIntegerValue()),
            'kind' => fn(ParseNode $n) => $o->setKind($n->getEnumValue(WhatsAppButtonKind::class)),
            'opensUnsubscribeLink' => fn(ParseNode $n) => $o->setOpensUnsubscribeLink($n->getBooleanValue()),
            'optOut' => fn(ParseNode $n) => $o->setOptOut($n->getBooleanValue()),
            'phoneNumber' => fn(ParseNode $n) => $o->setPhoneNumber($n->getStringValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'tracksSuffix' => fn(ParseNode $n) => $o->setTracksSuffix($n->getBooleanValue()),
            'url' => fn(ParseNode $n) => $o->setUrl($n->getStringValue()),
            'variables' => fn(ParseNode $n) => $o->setVariables($n->getCollectionOfObjectValues([WhatsAppTemplateVariable::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the index property value. The button's place among the template's buttons, from 0
     * @return int|null
    */
    public function getIndex(): ?int {
        $val = $this->getBackingStore()->get('index');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'index'");
    }

    /**
     * Gets the kind property value. What the button does
     * @return WhatsAppButtonKind|null
    */
    public function getKind(): ?WhatsAppButtonKind {
        $val = $this->getBackingStore()->get('kind');
        if (is_null($val) || $val instanceof WhatsAppButtonKind) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'kind'");
    }

    /**
     * Gets the opensUnsubscribeLink property value. Whether `{{ unsubscribe_url }}` in the suffix opens the unsubscribe page: the button's URL is the start of the unsubscribe link
     * @return bool|null
    */
    public function getOpensUnsubscribeLink(): ?bool {
        $val = $this->getBackingStore()->get('opensUnsubscribeLink');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'opensUnsubscribeLink'");
    }

    /**
     * Gets the optOut property value. Whether a tap on the button unsubscribes the person: a quick reply whose label is the opt-out of a marketing template. A tap on any other button is an ordinary reply
     * @return bool|null
    */
    public function getOptOut(): ?bool {
        $val = $this->getBackingStore()->get('optOut');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'optOut'");
    }

    /**
     * Gets the phoneNumber property value. The number of a phone button, else empty
     * @return string|null
    */
    public function getPhoneNumber(): ?string {
        $val = $this->getBackingStore()->get('phoneNumber');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'phoneNumber'");
    }

    /**
     * Gets the text property value. The button's label
     * @return string|null
    */
    public function getText(): ?string {
        $val = $this->getBackingStore()->get('text');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'text'");
    }

    /**
     * Gets the tracksSuffix property value. Whether a full link mapped to the suffix is tracked: the button's URL starts with the Workspace's Tracking domain
     * @return bool|null
    */
    public function getTracksSuffix(): ?bool {
        $val = $this->getBackingStore()->get('tracksSuffix');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'tracksSuffix'");
    }

    /**
     * Gets the url property value. The URL of a URL button, else empty
     * @return string|null
    */
    public function getUrl(): ?string {
        $val = $this->getBackingStore()->get('url');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'url'");
    }

    /**
     * Gets the variables property value. The URL's variable, whose value is the button's suffix
     * @return array<WhatsAppTemplateVariable>|null
    */
    public function getVariables(): ?array {
        $val = $this->getBackingStore()->get('variables');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, WhatsAppTemplateVariable::class);
            /** @var array<WhatsAppTemplateVariable>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'variables'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeBooleanValue('breaksUnsubscribeLink', $this->getBreaksUnsubscribeLink());
        $writer->writeIntegerValue('index', $this->getIndex());
        $writer->writeEnumValue('kind', $this->getKind());
        $writer->writeBooleanValue('opensUnsubscribeLink', $this->getOpensUnsubscribeLink());
        $writer->writeBooleanValue('optOut', $this->getOptOut());
        $writer->writeStringValue('phoneNumber', $this->getPhoneNumber());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeBooleanValue('tracksSuffix', $this->getTracksSuffix());
        $writer->writeStringValue('url', $this->getUrl());
        $writer->writeCollectionOfObjectValues('variables', $this->getVariables());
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
     * Sets the breaksUnsubscribeLink property value. Whether `{{ unsubscribe_url }}` in the suffix would make a broken link, which Schedule and Publish refuse: the button's URL is on the tracking domain and is not the start of the unsubscribe link. With this and `opensUnsubscribeLink` both false the whole link is added to the button's URL
     * @param bool|null $value Value to set for the breaksUnsubscribeLink property.
    */
    public function setBreaksUnsubscribeLink(?bool $value): void {
        $this->getBackingStore()->set('breaksUnsubscribeLink', $value);
    }

    /**
     * Sets the index property value. The button's place among the template's buttons, from 0
     * @param int|null $value Value to set for the index property.
    */
    public function setIndex(?int $value): void {
        $this->getBackingStore()->set('index', $value);
    }

    /**
     * Sets the kind property value. What the button does
     * @param WhatsAppButtonKind|null $value Value to set for the kind property.
    */
    public function setKind(?WhatsAppButtonKind $value): void {
        $this->getBackingStore()->set('kind', $value);
    }

    /**
     * Sets the opensUnsubscribeLink property value. Whether `{{ unsubscribe_url }}` in the suffix opens the unsubscribe page: the button's URL is the start of the unsubscribe link
     * @param bool|null $value Value to set for the opensUnsubscribeLink property.
    */
    public function setOpensUnsubscribeLink(?bool $value): void {
        $this->getBackingStore()->set('opensUnsubscribeLink', $value);
    }

    /**
     * Sets the optOut property value. Whether a tap on the button unsubscribes the person: a quick reply whose label is the opt-out of a marketing template. A tap on any other button is an ordinary reply
     * @param bool|null $value Value to set for the optOut property.
    */
    public function setOptOut(?bool $value): void {
        $this->getBackingStore()->set('optOut', $value);
    }

    /**
     * Sets the phoneNumber property value. The number of a phone button, else empty
     * @param string|null $value Value to set for the phoneNumber property.
    */
    public function setPhoneNumber(?string $value): void {
        $this->getBackingStore()->set('phoneNumber', $value);
    }

    /**
     * Sets the text property value. The button's label
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->getBackingStore()->set('text', $value);
    }

    /**
     * Sets the tracksSuffix property value. Whether a full link mapped to the suffix is tracked: the button's URL starts with the Workspace's Tracking domain
     * @param bool|null $value Value to set for the tracksSuffix property.
    */
    public function setTracksSuffix(?bool $value): void {
        $this->getBackingStore()->set('tracksSuffix', $value);
    }

    /**
     * Sets the url property value. The URL of a URL button, else empty
     * @param string|null $value Value to set for the url property.
    */
    public function setUrl(?string $value): void {
        $this->getBackingStore()->set('url', $value);
    }

    /**
     * Sets the variables property value. The URL's variable, whose value is the button's suffix
     * @param array<WhatsAppTemplateVariable>|null $value Value to set for the variables property.
    */
    public function setVariables(?array $value): void {
        $this->getBackingStore()->set('variables', $value);
    }

}
