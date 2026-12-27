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
 * A Variant of a Telegram Broadcast as stored: Telegram's content (ADR 0152)
*/
class TelegramBroadcastVariant implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new TelegramBroadcastVariant and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return TelegramBroadcastVariant
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): TelegramBroadcastVariant {
        return new TelegramBroadcastVariant();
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
     * Gets the buttons property value. The link buttons under the message, one per row, in order
     * @return array<TelegramButton>|null
    */
    public function getButtons(): ?array {
        $val = $this->getBackingStore()->get('buttons');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, TelegramButton::class);
            /** @var array<TelegramButton>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'buttons'");
    }

    /**
     * Gets the channel property value. The Channel the content is for
     * @return TelegramBroadcastVariant_channel|null
    */
    public function getChannel(): ?TelegramBroadcastVariant_channel {
        $val = $this->getBackingStore()->get('channel');
        if (is_null($val) || $val instanceof TelegramBroadcastVariant_channel) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'channel'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'buttons' => fn(ParseNode $n) => $o->setButtons($n->getCollectionOfObjectValues([TelegramButton::class, 'createFromDiscriminatorValue'])),
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(TelegramBroadcastVariant_channel::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'imageUrl' => fn(ParseNode $n) => $o->setImageUrl($n->getObjectValue([TelegramBroadcastVariant_imageUrl::class, 'createFromDiscriminatorValue'])),
            'linkPreview' => fn(ParseNode $n) => $o->setLinkPreview($n->getBooleanValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
            'unsubscribeButton' => fn(ParseNode $n) => $o->setUnsubscribeButton($n->getObjectValue([TelegramBroadcastVariant_unsubscribeButton::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the id property value. The Variant's id, which an update may send back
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
     * Gets the imageUrl property value. The https image sent with the message, its caption being the text; null for a text message
     * @return TelegramBroadcastVariant_imageUrl|null
    */
    public function getImageUrl(): ?TelegramBroadcastVariant_imageUrl {
        $val = $this->getBackingStore()->get('imageUrl');
        if (is_null($val) || $val instanceof TelegramBroadcastVariant_imageUrl) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'imageUrl'");
    }

    /**
     * Gets the linkPreview property value. Whether a link in the text unfolds a preview
     * @return bool|null
    */
    public function getLinkPreview(): ?bool {
        $val = $this->getBackingStore()->get('linkPreview');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'linkPreview'");
    }

    /**
     * Gets the text property value. The message text in Telegram's HTML subset, with Liquid merge tags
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
     * Gets the unsubscribeButton property value. The label of the unsubscribe button under the message; null for none
     * @return TelegramBroadcastVariant_unsubscribeButton|null
    */
    public function getUnsubscribeButton(): ?TelegramBroadcastVariant_unsubscribeButton {
        $val = $this->getBackingStore()->get('unsubscribeButton');
        if (is_null($val) || $val instanceof TelegramBroadcastVariant_unsubscribeButton) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'unsubscribeButton'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeCollectionOfObjectValues('buttons', $this->getButtons());
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeObjectValue('imageUrl', $this->getImageUrl());
        $writer->writeBooleanValue('linkPreview', $this->getLinkPreview());
        $writer->writeStringValue('text', $this->getText());
        $writer->writeObjectValue('unsubscribeButton', $this->getUnsubscribeButton());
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
     * Sets the buttons property value. The link buttons under the message, one per row, in order
     * @param array<TelegramButton>|null $value Value to set for the buttons property.
    */
    public function setButtons(?array $value): void {
        $this->getBackingStore()->set('buttons', $value);
    }

    /**
     * Sets the channel property value. The Channel the content is for
     * @param TelegramBroadcastVariant_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?TelegramBroadcastVariant_channel $value): void {
        $this->getBackingStore()->set('channel', $value);
    }

    /**
     * Sets the id property value. The Variant's id, which an update may send back
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->getBackingStore()->set('id', $value);
    }

    /**
     * Sets the imageUrl property value. The https image sent with the message, its caption being the text; null for a text message
     * @param TelegramBroadcastVariant_imageUrl|null $value Value to set for the imageUrl property.
    */
    public function setImageUrl(?TelegramBroadcastVariant_imageUrl $value): void {
        $this->getBackingStore()->set('imageUrl', $value);
    }

    /**
     * Sets the linkPreview property value. Whether a link in the text unfolds a preview
     * @param bool|null $value Value to set for the linkPreview property.
    */
    public function setLinkPreview(?bool $value): void {
        $this->getBackingStore()->set('linkPreview', $value);
    }

    /**
     * Sets the text property value. The message text in Telegram's HTML subset, with Liquid merge tags
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->getBackingStore()->set('text', $value);
    }

    /**
     * Sets the unsubscribeButton property value. The label of the unsubscribe button under the message; null for none
     * @param TelegramBroadcastVariant_unsubscribeButton|null $value Value to set for the unsubscribeButton property.
    */
    public function setUnsubscribeButton(?TelegramBroadcastVariant_unsubscribeButton $value): void {
        $this->getBackingStore()->set('unsubscribeButton', $value);
    }

}
