<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Serialization\Parsable;
use Microsoft\Kiota\Abstractions\Serialization\ParseNode;
use Microsoft\Kiota\Abstractions\Serialization\SerializationWriter;
use Microsoft\Kiota\Abstractions\Store\BackedModel;
use Microsoft\Kiota\Abstractions\Store\BackingStore;
use Microsoft\Kiota\Abstractions\Store\BackingStoreFactorySingleton;
use Microsoft\Kiota\Abstractions\Types\TypeUtils;

/**
 * Request body for creating an email broadcast: an omitted field takes its default
*/
class CreateEmailBroadcastInput implements BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new CreateEmailBroadcastInput and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return CreateEmailBroadcastInput
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): CreateEmailBroadcastInput {
        return new CreateEmailBroadcastInput();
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
            'fromEmail' => fn(ParseNode $n) => $o->setFromEmail($n->getObjectValue([EmailAddress::class, 'createFromDiscriminatorValue'])),
            'integrationId' => fn(ParseNode $n) => $o->setIntegrationId($n->getObjectValue([EntityId::class, 'createFromDiscriminatorValue'])),
            'name' => fn(ParseNode $n) => $o->setName($n->getStringValue()),
            'segmentId' => fn(ParseNode $n) => $o->setSegmentId($n->getStringValue()),
            'testDuration' => fn(ParseNode $n) => $o->setTestDuration($n->getObjectValue([SplitTestHours::class, 'createFromDiscriminatorValue'])),
            'testShare' => fn(ParseNode $n) => $o->setTestShare($n->getObjectValue([SplitTestShare::class, 'createFromDiscriminatorValue'])),
            'topicId' => fn(ParseNode $n) => $o->setTopicId($n->getObjectValue([EntityId::class, 'createFromDiscriminatorValue'])),
            'variants' => fn(ParseNode $n) => $o->setVariants($n->getCollectionOfObjectValues([EmailBroadcastVariantInput::class, 'createFromDiscriminatorValue'])),
            'winnerMetric' => fn(ParseNode $n) => $o->setWinnerMetric($n->getEnumValue(WinnerMetric::class)),
        ];
    }

    /**
     * Gets the fromEmail property value. Sender email address: it must be on a verified Sending domain of the workspace, or the create is a 400. Null or omitted means the integration's default.
     * @return EmailAddress|null
    */
    public function getFromEmail(): ?EmailAddress {
        $val = $this->getBackingStore()->get('fromEmail');
        if (is_null($val) || $val instanceof EmailAddress) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'fromEmail'");
    }

    /**
     * Gets the integrationId property value. Sending integration, of the broadcast's Channel; null or omitted means the Channel's default. An archived integration, or one of another Channel, is refused with 400.
     * @return EntityId|null
    */
    public function getIntegrationId(): ?EntityId {
        $val = $this->getBackingStore()->get('integrationId');
        if (is_null($val) || $val instanceof EntityId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'integrationId'");
    }

    /**
     * Gets the name property value. Internal broadcast name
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
     * Gets the segmentId property value. The segment the broadcast goes to; all contacts is a segment whose condition is empty. Omitted leaves the audience to be chosen later (ADR 0149): Send and Schedule refuse the draft with 400 until an update or a change of its segment names one. An archived segment is refused with 400.
     * @return string|null
    */
    public function getSegmentId(): ?string {
        $val = $this->getBackingStore()->get('segmentId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'segmentId'");
    }

    /**
     * Gets the testDuration property value. Test hours; default 4, 24 on revenue
     * @return SplitTestHours|null
    */
    public function getTestDuration(): ?SplitTestHours {
        $val = $this->getBackingStore()->get('testDuration');
        if (is_null($val) || $val instanceof SplitTestHours) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'testDuration'");
    }

    /**
     * Gets the testShare property value. Test share %, default 20
     * @return SplitTestShare|null
    */
    public function getTestShare(): ?SplitTestShare {
        $val = $this->getBackingStore()->get('testShare');
        if (is_null($val) || $val instanceof SplitTestShare) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'testShare'");
    }

    /**
     * Gets the topicId property value. The topic the broadcast belongs to (ADR 0276): an opt-out of it stops the broadcast's email, and its unsubscribe link leaves the topic. Null or omitted is none. An unknown or archived topic is refused with 400.
     * @return EntityId|null
    */
    public function getTopicId(): ?EntityId {
        $val = $this->getBackingStore()->get('topicId');
        if (is_null($val) || $val instanceof EntityId) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'topicId'");
    }

    /**
     * Gets the variants property value. Its content: one Variant, or up to 8 to split test; omitted is an empty subject and body from the integration's default sender
     * @return array<EmailBroadcastVariantInput>|null
    */
    public function getVariants(): ?array {
        $val = $this->getBackingStore()->get('variants');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, EmailBroadcastVariantInput::class);
            /** @var array<EmailBroadcastVariantInput>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'variants'");
    }

    /**
     * Gets the winnerMetric property value. Default click_rate
     * @return WinnerMetric|null
    */
    public function getWinnerMetric(): ?WinnerMetric {
        $val = $this->getBackingStore()->get('winnerMetric');
        if (is_null($val) || $val instanceof WinnerMetric) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'winnerMetric'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeObjectValue('fromEmail', $this->getFromEmail());
        $writer->writeObjectValue('integrationId', $this->getIntegrationId());
        $writer->writeStringValue('name', $this->getName());
        $writer->writeStringValue('segmentId', $this->getSegmentId());
        $writer->writeObjectValue('testDuration', $this->getTestDuration());
        $writer->writeObjectValue('testShare', $this->getTestShare());
        $writer->writeObjectValue('topicId', $this->getTopicId());
        $writer->writeCollectionOfObjectValues('variants', $this->getVariants());
        $writer->writeEnumValue('winnerMetric', $this->getWinnerMetric());
    }

    /**
     * Sets the BackingStore property value. Stores model information.
     * @param BackingStore $value Value to set for the BackingStore property.
    */
    public function setBackingStore(BackingStore $value): void {
        $this->backingStore = $value;
    }

    /**
     * Sets the fromEmail property value. Sender email address: it must be on a verified Sending domain of the workspace, or the create is a 400. Null or omitted means the integration's default.
     * @param EmailAddress|null $value Value to set for the fromEmail property.
    */
    public function setFromEmail(?EmailAddress $value): void {
        $this->getBackingStore()->set('fromEmail', $value);
    }

    /**
     * Sets the integrationId property value. Sending integration, of the broadcast's Channel; null or omitted means the Channel's default. An archived integration, or one of another Channel, is refused with 400.
     * @param EntityId|null $value Value to set for the integrationId property.
    */
    public function setIntegrationId(?EntityId $value): void {
        $this->getBackingStore()->set('integrationId', $value);
    }

    /**
     * Sets the name property value. Internal broadcast name
     * @param string|null $value Value to set for the name property.
    */
    public function setName(?string $value): void {
        $this->getBackingStore()->set('name', $value);
    }

    /**
     * Sets the segmentId property value. The segment the broadcast goes to; all contacts is a segment whose condition is empty. Omitted leaves the audience to be chosen later (ADR 0149): Send and Schedule refuse the draft with 400 until an update or a change of its segment names one. An archived segment is refused with 400.
     * @param string|null $value Value to set for the segmentId property.
    */
    public function setSegmentId(?string $value): void {
        $this->getBackingStore()->set('segmentId', $value);
    }

    /**
     * Sets the testDuration property value. Test hours; default 4, 24 on revenue
     * @param SplitTestHours|null $value Value to set for the testDuration property.
    */
    public function setTestDuration(?SplitTestHours $value): void {
        $this->getBackingStore()->set('testDuration', $value);
    }

    /**
     * Sets the testShare property value. Test share %, default 20
     * @param SplitTestShare|null $value Value to set for the testShare property.
    */
    public function setTestShare(?SplitTestShare $value): void {
        $this->getBackingStore()->set('testShare', $value);
    }

    /**
     * Sets the topicId property value. The topic the broadcast belongs to (ADR 0276): an opt-out of it stops the broadcast's email, and its unsubscribe link leaves the topic. Null or omitted is none. An unknown or archived topic is refused with 400.
     * @param EntityId|null $value Value to set for the topicId property.
    */
    public function setTopicId(?EntityId $value): void {
        $this->getBackingStore()->set('topicId', $value);
    }

    /**
     * Sets the variants property value. Its content: one Variant, or up to 8 to split test; omitted is an empty subject and body from the integration's default sender
     * @param array<EmailBroadcastVariantInput>|null $value Value to set for the variants property.
    */
    public function setVariants(?array $value): void {
        $this->getBackingStore()->set('variants', $value);
    }

    /**
     * Sets the winnerMetric property value. Default click_rate
     * @param WinnerMetric|null $value Value to set for the winnerMetric property.
    */
    public function setWinnerMetric(?WinnerMetric $value): void {
        $this->getBackingStore()->set('winnerMetric', $value);
    }

}
