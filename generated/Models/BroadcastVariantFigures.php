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
 * What one Variant of a Split test did (ADR 0152), counted as the broadcast's own figures are.Recipients of the rest that wait for a Winner belong to no Variant yet.
*/
class BroadcastVariantFigures implements AdditionalDataHolder, BackedModel, Parsable 
{
    /**
     * @var BackingStore $backingStore Stores model information.
    */
    private BackingStore $backingStore;
    
    /**
     * Instantiates a new BroadcastVariantFigures and sets the default values.
    */
    public function __construct() {
        $this->backingStore = BackingStoreFactorySingleton::getInstance()->createBackingStore();
        $this->setAdditionalData([]);
    }

    /**
     * Creates a new instance of the appropriate class based on discriminator value
     * @param ParseNode $parseNode The parse node to use to read the discriminator value and create the object
     * @return BroadcastVariantFigures
    */
    public static function createFromDiscriminatorValue(ParseNode $parseNode): BroadcastVariantFigures {
        return new BroadcastVariantFigures();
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
     * Gets the cancelledCount property value. Recipients a Cancel left unsent: no message was created for them (ADR 0150). Zero unless the broadcast is cancelled.
     * @return int|null
    */
    public function getCancelledCount(): ?int {
        $val = $this->getBackingStore()->get('cancelledCount');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'cancelledCount'");
    }

    /**
     * Gets the clickedCount property value. Tracked messages that were clicked
     * @return int|null
    */
    public function getClickedCount(): ?int {
        $val = $this->getBackingStore()->get('clickedCount');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'clickedCount'");
    }

    /**
     * Gets the clickRate property value. Unique clicks ÷ tracked messages sent (0–1)
     * @return float|null
    */
    public function getClickRate(): ?float {
        $val = $this->getBackingStore()->get('clickRate');
        if (is_null($val) || is_float($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'clickRate'");
    }

    /**
     * Gets the failedCount property value. Messages that failed to send
     * @return int|null
    */
    public function getFailedCount(): ?int {
        $val = $this->getBackingStore()->get('failedCount');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'failedCount'");
    }

    /**
     * Gets the failureRate property value. Send failures ÷ recipients targeted (0–1)
     * @return float|null
    */
    public function getFailureRate(): ?float {
        $val = $this->getBackingStore()->get('failureRate');
        if (is_null($val) || is_float($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'failureRate'");
    }

    /**
     * The deserialization information for the current model
     * @return array<string, callable(ParseNode): void>
    */
    public function getFieldDeserializers(): array {
        $o = $this;
        return  [
            'cancelledCount' => fn(ParseNode $n) => $o->setCancelledCount($n->getIntegerValue()),
            'clickedCount' => fn(ParseNode $n) => $o->setClickedCount($n->getIntegerValue()),
            'clickRate' => fn(ParseNode $n) => $o->setClickRate($n->getFloatValue()),
            'failedCount' => fn(ParseNode $n) => $o->setFailedCount($n->getIntegerValue()),
            'failureRate' => fn(ParseNode $n) => $o->setFailureRate($n->getFloatValue()),
            'openedCount' => fn(ParseNode $n) => $o->setOpenedCount($n->getObjectValue([OpenCount::class, 'createFromDiscriminatorValue'])),
            'openRate' => fn(ParseNode $n) => $o->setOpenRate($n->getObjectValue([OpenRate::class, 'createFromDiscriminatorValue'])),
            'pendingCount' => fn(ParseNode $n) => $o->setPendingCount($n->getIntegerValue()),
            'recipientsTotal' => fn(ParseNode $n) => $o->setRecipientsTotal($n->getIntegerValue()),
            'results' => fn(ParseNode $n) => $o->setResults($n->getCollectionOfObjectValues([WorkspaceResultNamedFigure::class, 'createFromDiscriminatorValue'])),
            'revenue' => fn(ParseNode $n) => $o->setRevenue($n->getObjectValue([MessageRevenue::class, 'createFromDiscriminatorValue'])),
            'revenuePerRecipient' => fn(ParseNode $n) => $o->setRevenuePerRecipient($n->getObjectValue([RevenuePerRecipient::class, 'createFromDiscriminatorValue'])),
            'sentCount' => fn(ParseNode $n) => $o->setSentCount($n->getIntegerValue()),
            'skippedByReason' => fn(ParseNode $n) => $o->setSkippedByReason($n->getCollectionOfObjectValues([SkippedReasonCount::class, 'createFromDiscriminatorValue'])),
            'skippedCount' => fn(ParseNode $n) => $o->setSkippedCount($n->getIntegerValue()),
            'unconfirmedCount' => fn(ParseNode $n) => $o->setUnconfirmedCount($n->getIntegerValue()),
            'unsubscribedCount' => fn(ParseNode $n) => $o->setUnsubscribedCount($n->getIntegerValue()),
            'unsubscribeRate' => fn(ParseNode $n) => $o->setUnsubscribeRate($n->getFloatValue()),
            'untrackedCount' => fn(ParseNode $n) => $o->setUntrackedCount($n->getIntegerValue()),
            'variantId' => fn(ParseNode $n) => $o->setVariantId($n->getStringValue()),
            'waitingByCause' => fn(ParseNode $n) => $o->setWaitingByCause($n->getCollectionOfObjectValues([DeferralCauseCount::class, 'createFromDiscriminatorValue'])),
        ];
    }

    /**
     * Gets the openedCount property value. Tracked messages that were opened; null on a Channel that cannot tell
     * @return OpenCount|null
    */
    public function getOpenedCount(): ?OpenCount {
        $val = $this->getBackingStore()->get('openedCount');
        if (is_null($val) || $val instanceof OpenCount) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'openedCount'");
    }

    /**
     * Gets the openRate property value. Unique opens over tracked messages sent (0-1); null on a Channel that reports no opens
     * @return OpenRate|null
    */
    public function getOpenRate(): ?OpenRate {
        $val = $this->getBackingStore()->get('openRate');
        if (is_null($val) || $val instanceof OpenRate) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'openRate'");
    }

    /**
     * Gets the pendingCount property value. Recipients whose send has not ended yet; none on a cancelled broadcast but a message already handed over
     * @return int|null
    */
    public function getPendingCount(): ?int {
        $val = $this->getBackingStore()->get('pendingCount');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'pendingCount'");
    }

    /**
     * Gets the recipientsTotal property value. Number of recipients the broadcast targets
     * @return int|null
    */
    public function getRecipientsTotal(): ?int {
        $val = $this->getBackingStore()->get('recipientsTotal');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'recipientsTotal'");
    }

    /**
     * Gets the results property value. Each Result after a click on this Variant (ADR 0404), in the list's order. No Winner is picked by one
     * @return array<WorkspaceResultNamedFigure>|null
    */
    public function getResults(): ?array {
        $val = $this->getBackingStore()->get('results');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, WorkspaceResultNamedFigure::class);
            /** @var array<WorkspaceResultNamedFigure>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'results'");
    }

    /**
     * Gets the revenue property value. Orders credited to the broadcast by a click on this Variant, and their net revenue (ADR 0064)
     * @return MessageRevenue|null
    */
    public function getRevenue(): ?MessageRevenue {
        $val = $this->getBackingStore()->get('revenue');
        if (is_null($val) || $val instanceof MessageRevenue) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'revenue'");
    }

    /**
     * Gets the revenuePerRecipient property value. The Variant's attributed revenue over its tracked messages (ADR 0191)
     * @return RevenuePerRecipient|null
    */
    public function getRevenuePerRecipient(): ?RevenuePerRecipient {
        $val = $this->getBackingStore()->get('revenuePerRecipient');
        if (is_null($val) || $val instanceof RevenuePerRecipient) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'revenuePerRecipient'");
    }

    /**
     * Gets the sentCount property value. Messages successfully handed to the provider
     * @return int|null
    */
    public function getSentCount(): ?int {
        $val = $this->getBackingStore()->get('sentCount');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'sentCount'");
    }

    /**
     * Gets the skippedByReason property value. The skipped recipients by Skipped reason (ADR 0178): every reason of the closed list in its order, one none was skipped for at zero; they add up to `skippedCount`
     * @return array<SkippedReasonCount>|null
    */
    public function getSkippedByReason(): ?array {
        $val = $this->getBackingStore()->get('skippedByReason');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, SkippedReasonCount::class);
            /** @var array<SkippedReasonCount>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'skippedByReason'");
    }

    /**
     * Gets the skippedCount property value. Recipients skipped at send time: no destination any more, or an opt-out that landed after planning
     * @return int|null
    */
    public function getSkippedCount(): ?int {
        $val = $this->getBackingStore()->get('skippedCount');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'skippedCount'");
    }

    /**
     * Gets the unconfirmedCount property value. Messages handed to the provider whose answer never came (ADR 0245): they may or may not have gone out, and are never sent again. Not in `sentCount`
     * @return int|null
    */
    public function getUnconfirmedCount(): ?int {
        $val = $this->getBackingStore()->get('unconfirmedCount');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'unconfirmedCount'");
    }

    /**
     * Gets the unsubscribedCount property value. Recipients that unsubscribed via this broadcast
     * @return int|null
    */
    public function getUnsubscribedCount(): ?int {
        $val = $this->getBackingStore()->get('unsubscribedCount');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'unsubscribedCount'");
    }

    /**
     * Gets the unsubscribeRate property value. Unsubscribes ÷ messages sent (0–1)
     * @return float|null
    */
    public function getUnsubscribeRate(): ?float {
        $val = $this->getBackingStore()->get('unsubscribeRate');
        if (is_null($val) || is_float($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'unsubscribeRate'");
    }

    /**
     * Gets the untrackedCount property value. Messages sent that are not tracked: sent untracked, or whose tracking was withdrawn since (ADR 0120). They count in no click figure, and the tracked messages are the sent count less these.
     * @return int|null
    */
    public function getUntrackedCount(): ?int {
        $val = $this->getBackingStore()->get('untrackedCount');
        if (is_null($val) || is_int($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'untrackedCount'");
    }

    /**
     * Gets the variantId property value. The Variant the figures are of
     * @return string|null
    */
    public function getVariantId(): ?string {
        $val = $this->getBackingStore()->get('variantId');
        if (is_null($val) || is_string($val)) {
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'variantId'");
    }

    /**
     * Gets the waitingByCause property value. The pending recipients whose send waits now, by the cause of its latest Deferral (ADR 0178): every cause of the closed list in its order, one none waits for at zero; all zero once the broadcast is no longer sending
     * @return array<DeferralCauseCount>|null
    */
    public function getWaitingByCause(): ?array {
        $val = $this->getBackingStore()->get('waitingByCause');
        if (is_array($val) || is_null($val)) {
            TypeUtils::validateCollectionValues($val, DeferralCauseCount::class);
            /** @var array<DeferralCauseCount>|null $val */
            return $val;
        }
        throw new \UnexpectedValueException("Invalid type found in backing store for 'waitingByCause'");
    }

    /**
     * Serializes information the current object
     * @param SerializationWriter $writer Serialization writer to use to serialize this model
    */
    public function serialize(SerializationWriter $writer): void {
        $writer->writeIntegerValue('cancelledCount', $this->getCancelledCount());
        $writer->writeIntegerValue('clickedCount', $this->getClickedCount());
        $writer->writeFloatValue('clickRate', $this->getClickRate());
        $writer->writeIntegerValue('failedCount', $this->getFailedCount());
        $writer->writeFloatValue('failureRate', $this->getFailureRate());
        $writer->writeObjectValue('openedCount', $this->getOpenedCount());
        $writer->writeObjectValue('openRate', $this->getOpenRate());
        $writer->writeIntegerValue('pendingCount', $this->getPendingCount());
        $writer->writeIntegerValue('recipientsTotal', $this->getRecipientsTotal());
        $writer->writeCollectionOfObjectValues('results', $this->getResults());
        $writer->writeObjectValue('revenue', $this->getRevenue());
        $writer->writeObjectValue('revenuePerRecipient', $this->getRevenuePerRecipient());
        $writer->writeIntegerValue('sentCount', $this->getSentCount());
        $writer->writeCollectionOfObjectValues('skippedByReason', $this->getSkippedByReason());
        $writer->writeIntegerValue('skippedCount', $this->getSkippedCount());
        $writer->writeIntegerValue('unconfirmedCount', $this->getUnconfirmedCount());
        $writer->writeIntegerValue('unsubscribedCount', $this->getUnsubscribedCount());
        $writer->writeFloatValue('unsubscribeRate', $this->getUnsubscribeRate());
        $writer->writeIntegerValue('untrackedCount', $this->getUntrackedCount());
        $writer->writeStringValue('variantId', $this->getVariantId());
        $writer->writeCollectionOfObjectValues('waitingByCause', $this->getWaitingByCause());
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
     * Sets the cancelledCount property value. Recipients a Cancel left unsent: no message was created for them (ADR 0150). Zero unless the broadcast is cancelled.
     * @param int|null $value Value to set for the cancelledCount property.
    */
    public function setCancelledCount(?int $value): void {
        $this->getBackingStore()->set('cancelledCount', $value);
    }

    /**
     * Sets the clickedCount property value. Tracked messages that were clicked
     * @param int|null $value Value to set for the clickedCount property.
    */
    public function setClickedCount(?int $value): void {
        $this->getBackingStore()->set('clickedCount', $value);
    }

    /**
     * Sets the clickRate property value. Unique clicks ÷ tracked messages sent (0–1)
     * @param float|null $value Value to set for the clickRate property.
    */
    public function setClickRate(?float $value): void {
        $this->getBackingStore()->set('clickRate', $value);
    }

    /**
     * Sets the failedCount property value. Messages that failed to send
     * @param int|null $value Value to set for the failedCount property.
    */
    public function setFailedCount(?int $value): void {
        $this->getBackingStore()->set('failedCount', $value);
    }

    /**
     * Sets the failureRate property value. Send failures ÷ recipients targeted (0–1)
     * @param float|null $value Value to set for the failureRate property.
    */
    public function setFailureRate(?float $value): void {
        $this->getBackingStore()->set('failureRate', $value);
    }

    /**
     * Sets the openedCount property value. Tracked messages that were opened; null on a Channel that cannot tell
     * @param OpenCount|null $value Value to set for the openedCount property.
    */
    public function setOpenedCount(?OpenCount $value): void {
        $this->getBackingStore()->set('openedCount', $value);
    }

    /**
     * Sets the openRate property value. Unique opens over tracked messages sent (0-1); null on a Channel that reports no opens
     * @param OpenRate|null $value Value to set for the openRate property.
    */
    public function setOpenRate(?OpenRate $value): void {
        $this->getBackingStore()->set('openRate', $value);
    }

    /**
     * Sets the pendingCount property value. Recipients whose send has not ended yet; none on a cancelled broadcast but a message already handed over
     * @param int|null $value Value to set for the pendingCount property.
    */
    public function setPendingCount(?int $value): void {
        $this->getBackingStore()->set('pendingCount', $value);
    }

    /**
     * Sets the recipientsTotal property value. Number of recipients the broadcast targets
     * @param int|null $value Value to set for the recipientsTotal property.
    */
    public function setRecipientsTotal(?int $value): void {
        $this->getBackingStore()->set('recipientsTotal', $value);
    }

    /**
     * Sets the results property value. Each Result after a click on this Variant (ADR 0404), in the list's order. No Winner is picked by one
     * @param array<WorkspaceResultNamedFigure>|null $value Value to set for the results property.
    */
    public function setResults(?array $value): void {
        $this->getBackingStore()->set('results', $value);
    }

    /**
     * Sets the revenue property value. Orders credited to the broadcast by a click on this Variant, and their net revenue (ADR 0064)
     * @param MessageRevenue|null $value Value to set for the revenue property.
    */
    public function setRevenue(?MessageRevenue $value): void {
        $this->getBackingStore()->set('revenue', $value);
    }

    /**
     * Sets the revenuePerRecipient property value. The Variant's attributed revenue over its tracked messages (ADR 0191)
     * @param RevenuePerRecipient|null $value Value to set for the revenuePerRecipient property.
    */
    public function setRevenuePerRecipient(?RevenuePerRecipient $value): void {
        $this->getBackingStore()->set('revenuePerRecipient', $value);
    }

    /**
     * Sets the sentCount property value. Messages successfully handed to the provider
     * @param int|null $value Value to set for the sentCount property.
    */
    public function setSentCount(?int $value): void {
        $this->getBackingStore()->set('sentCount', $value);
    }

    /**
     * Sets the skippedByReason property value. The skipped recipients by Skipped reason (ADR 0178): every reason of the closed list in its order, one none was skipped for at zero; they add up to `skippedCount`
     * @param array<SkippedReasonCount>|null $value Value to set for the skippedByReason property.
    */
    public function setSkippedByReason(?array $value): void {
        $this->getBackingStore()->set('skippedByReason', $value);
    }

    /**
     * Sets the skippedCount property value. Recipients skipped at send time: no destination any more, or an opt-out that landed after planning
     * @param int|null $value Value to set for the skippedCount property.
    */
    public function setSkippedCount(?int $value): void {
        $this->getBackingStore()->set('skippedCount', $value);
    }

    /**
     * Sets the unconfirmedCount property value. Messages handed to the provider whose answer never came (ADR 0245): they may or may not have gone out, and are never sent again. Not in `sentCount`
     * @param int|null $value Value to set for the unconfirmedCount property.
    */
    public function setUnconfirmedCount(?int $value): void {
        $this->getBackingStore()->set('unconfirmedCount', $value);
    }

    /**
     * Sets the unsubscribedCount property value. Recipients that unsubscribed via this broadcast
     * @param int|null $value Value to set for the unsubscribedCount property.
    */
    public function setUnsubscribedCount(?int $value): void {
        $this->getBackingStore()->set('unsubscribedCount', $value);
    }

    /**
     * Sets the unsubscribeRate property value. Unsubscribes ÷ messages sent (0–1)
     * @param float|null $value Value to set for the unsubscribeRate property.
    */
    public function setUnsubscribeRate(?float $value): void {
        $this->getBackingStore()->set('unsubscribeRate', $value);
    }

    /**
     * Sets the untrackedCount property value. Messages sent that are not tracked: sent untracked, or whose tracking was withdrawn since (ADR 0120). They count in no click figure, and the tracked messages are the sent count less these.
     * @param int|null $value Value to set for the untrackedCount property.
    */
    public function setUntrackedCount(?int $value): void {
        $this->getBackingStore()->set('untrackedCount', $value);
    }

    /**
     * Sets the variantId property value. The Variant the figures are of
     * @param string|null $value Value to set for the variantId property.
    */
    public function setVariantId(?string $value): void {
        $this->getBackingStore()->set('variantId', $value);
    }

    /**
     * Sets the waitingByCause property value. The pending recipients whose send waits now, by the cause of its latest Deferral (ADR 0178): every cause of the closed list in its order, one none waits for at zero; all zero once the broadcast is no longer sending
     * @param array<DeferralCauseCount>|null $value Value to set for the waitingByCause property.
    */
    public function setWaitingByCause(?array $value): void {
        $this->getBackingStore()->set('waitingByCause', $value);
    }

}
