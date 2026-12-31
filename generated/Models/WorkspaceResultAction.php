<?php

namespace Sphericon\Generated\Models;

use Microsoft\Kiota\Abstractions\Enum;

class WorkspaceResultAction extends Enum {
    public const ONSITE_FORM_CLICKED = "onsite_form.clicked";
    public const ONSITE_FORM_SUBMITTED = "onsite_form.submitted";
    public const CONTACT_CREATED = "contact.created";
    public const EMAIL_CONFIRMED = "email.confirmed";
    public const EMAIL_VERIFIED = "email.verified";
    public const CONTACT_TAGGED = "contact.tagged";
    public const CONTACT_UNTAGGED = "contact.untagged";
    public const CONTACT_FIELD_CHANGED = "contact.field_changed";
    public const AUTOMATION_ENROLLED = "automation.enrolled";
    public const AUTOMATION_COMPLETED = "automation.completed";
    public const AUTOMATION_GOAL_REACHED = "automation.goal_reached";
    public const AUTOMATION_EXITED = "automation.exited";
    public const TELEGRAM_BOUND = "telegram.bound";
    public const SMS_CONFIRMED = "sms.confirmed";
    public const WHATSAPP_CONFIRMED = "whatsapp.confirmed";
    public const WHATSAPP_NUMBER_CHANGED = "whatsapp.number_changed";
    public const WHATSAPP_ENGAGEMENT_TRACKING_GRANTED = "whatsapp.engagement_tracking_granted";
    public const WHATSAPP_ENGAGEMENT_TRACKING_DENIED = "whatsapp.engagement_tracking_denied";
    public const EMAIL_ENGAGEMENT_TRACKING_GRANTED = "email.engagement_tracking_granted";
    public const EMAIL_ENGAGEMENT_TRACKING_DENIED = "email.engagement_tracking_denied";
    public const SMS_ENGAGEMENT_TRACKING_GRANTED = "sms.engagement_tracking_granted";
    public const SMS_ENGAGEMENT_TRACKING_DENIED = "sms.engagement_tracking_denied";
    public const TELEGRAM_ENGAGEMENT_TRACKING_GRANTED = "telegram.engagement_tracking_granted";
    public const TELEGRAM_ENGAGEMENT_TRACKING_DENIED = "telegram.engagement_tracking_denied";
}
