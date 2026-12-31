<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;

/**
 * The Variant of an SMS Broadcast as an update writes it: an omitted field keeps its value
*/
class UpdateSmsBroadcastVariantInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new UpdateSmsBroadcastVariantInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return UpdateSmsBroadcastVariantInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): UpdateSmsBroadcastVariantInput {
        return new UpdateSmsBroadcastVariantInput();
    }

    /**
     * Gets the BackingStore property value. Stores model information.
     * @return BackingStore
    */
    public function getBackingStore(): BackingStore {
        return $this->backingStore;
    }

    /**
     * Gets the channel property value. The Channel the content is for: the Broadcast's own, which an update cannot change
     * @return UpdateSmsBroadcastVariantInput_channel|null
    */
    public function getChannel(): ?UpdateSmsBroadcastVariantInput_channel {
        $val = $this->getBackingStore()->get('channel');
        if (is_null($val) || $val instanceof UpdateSmsBroadcastVariantInput_channel) {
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
            'channel' => fn(ParseNode $n) => $o->setChannel($n->getEnumValue(UpdateSmsBroadcastVariantInput_channel::class)),
            'id' => fn(ParseNode $n) => $o->setId($n->getStringValue()),
            'linkTracking' => fn(ParseNode $n) => $o->setLinkTracking($n->getBooleanValue()),
            'text' => fn(ParseNode $n) => $o->setText($n->getStringValue()),
        ];
    }

    /**
     * Gets the id property value. The id of the Variant to write; omitted is the Variant at its place in the list when no Variant names an id, else a new one. An id the Broadcast has no Variant of is refused with 400.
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
     * Gets the linkTracking property value. Whether each http(s) link of the text goes out as a short tracked link on the Tracking domain, whose clicks record `message.clicked` (ADR 0083). On when omitted.
     * @return bool|null
    */
    public function getLinkTracking(): ?bool {
        $val = $this->getBackingStore()->get('linkTracking');
        if (is_null($val) || is_bool($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'linkTracking'");
    }

    /**
     * Gets the text property value. The text, plain, with Liquid merge tags; nothing is appended to it. Schedule refuses a blank one, and a save one over the part limit, its links counted as short links while `linkTracking` is on.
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
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeEnumValue('channel', $this->getChannel());
        $writer->writeStringValue('id', $this->getId());
        $writer->writeBooleanValue('linkTracking', $this->getLinkTracking());
        $writer->writeStringValue('text', $this->getText());
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the channel property value. The Channel the content is for: the Broadcast's own, which an update cannot change
     * @param UpdateSmsBroadcastVariantInput_channel|null $value Value to set for the channel property.
    */
    public function setChannel(?UpdateSmsBroadcastVariantInput_channel $value): void {
        $this->getBackingStore()->set('channel', $value);
    }

    /**
     * Sets the id property value. The id of the Variant to write; omitted is the Variant at its place in the list when no Variant names an id, else a new one. An id the Broadcast has no Variant of is refused with 400.
     * @param string|null $value Value to set for the id property.
    */
    public function setId(?string $value): void {
        $this->getBackingStore()->set('id', $value);
    }

    /**
     * Sets the linkTracking property value. Whether each http(s) link of the text goes out as a short tracked link on the Tracking domain, whose clicks record `message.clicked` (ADR 0083). On when omitted.
     * @param bool|null $value Value to set for the linkTracking property.
    */
    public function setLinkTracking(?bool $value): void {
        $this->getBackingStore()->set('linkTracking', $value);
    }

    /**
     * Sets the text property value. The text, plain, with Liquid merge tags; nothing is appended to it. Schedule refuses a blank one, and a save one over the part limit, its links counted as short links while `linkTracking` is on.
     * @param string|null $value Value to set for the text property.
    */
    public function setText(?string $value): void {
        $this->getBackingStore()->set('text', $value);
    }

}
