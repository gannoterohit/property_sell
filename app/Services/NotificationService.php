<?php

namespace App\Services;

use App\Mail\BrandedMessageMail;
use App\Models\AdminNotification;
use App\Models\Enquiry;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * Get the authoritative Admin email address for alerts.
     */
    public static function getAdminEmail(): string
    {
        return config('mail.admin_email')
            ?: Setting::get('contact_email')
            ?: User::where('role', 'admin')->value('email')
            ?: config('mail.from.address', 'rohitgannote9009@gmail.com');
    }
    /**
     * Notify Tenant (User) + Admin when room contact details are unlocked.
     */
    public static function notifyContactUnlocked(User $user, Room $room): void
    {
        try {
            $room->loadMissing(['owner', 'broker']);

            // 1. Bell icon notification to Tenant
            try {
                UserNotification::send(
                    $user->id,
                    'contact_unlock',
                    "Contact Unlocked: {$room->title}",
                    "You've unlocked the owner contact for '{$room->title}'. Visit the room page to view the number.",
                    route('rooms.show', $room->slug),
                    'fa-key'
                );
            } catch (\Exception $e) {
                Log::warning("Bell notification for unlock failed: " . $e->getMessage());
            }

            // 2. Firebase Push Notification to Tenant (Mobile + Web)
            FirebaseService::sendToUser(
                $user,
                "Contact Unlocked 🔑",
                "You unlocked '{$room->title}'. Tap to view owner details.",
                ['type' => 'contact_unlock', 'room_slug' => $room->slug ?? ''],
                route('rooms.show', $room->slug)
            );

            // 3. Send Email Confirmation to Tenant (without exposing phone number — drives return traffic)
            if ($user && $user->email) {
                try {
                    Mail::to($user->email)->send(new BrandedMessageMail(
                        "Contact Details Unlocked: {$room->title}",
                        "Contact Unlocked Successfully",
                        "You have successfully unlocked the contact details for '{$room->title}'. Please click below to view the owner's phone number and details on ApnaNest.",
                        "Contact Unlocked",
                        "View Owner Details on Website",
                        route('rooms.show', $room->slug),
                        [
                            'Room Title' => $room->title,
                            'City'       => $room->city ?? 'N/A',
                            'Address'    => $room->address ?? 'N/A',
                            'Status'     => 'Unlocked (Active)',
                        ],
                        'primary',
                        'Note: You can view all your unlocked contacts anytime by visiting your ApnaNest account.'
                    ));
                } catch (\Exception $mailEx) {
                    Log::warning("Unlock confirmation email to tenant failed: " . $mailEx->getMessage());
                }
            }

            // 4. Admin Panel Notification & Firebase Push
            try {
                $owner = $room->owner;
                AdminNotification::send(
                    'lead_unlock',
                    'Contact Details Unlocked',
                    "Tenant {$user->name} unlocked contact for room '{$room->title}' (Owner: " . ($owner->name ?? 'N/A') . ")",
                    route('admin.all-rooms', ['search' => $room->title]),
                    'fa-key'
                );

                FirebaseService::sendToAdmins(
                    "Contact Unlocked 🔑",
                    "Tenant {$user->name} unlocked contact for '{$room->title}'",
                    ['type' => 'lead_unlock', 'room_id' => (string) $room->id],
                    route('admin.all-rooms', ['search' => $room->title])
                );
            } catch (\Exception $adminEx) {
                Log::warning("Admin notification for unlock failed: " . $adminEx->getMessage());
            }

            // 5. Send Instant Lead Email Alert to Property Host (Owner / Broker)
            $host = $room->listing_type === 'broker' ? ($room->broker ?: $room->owner) : $room->owner;
            if ($host && $host->email) {
                try {
                    $hostRoute = $host->role === 'broker' ? route('agent.enquiries') : route('owner.enquiries');

                    // Bell Notification to Host
                    UserNotification::send(
                        $host->id,
                        'lead_received',
                        "New Lead: {$user->name} unlocked '{$room->title}'",
                        "Tenant {$user->name} (Phone: " . ($user->phone ?? 'N/A') . ") has unlocked contact details for your listing '{$room->title}'.",
                        $hostRoute,
                        'fa-user-clock'
                    );

                    // Firebase Push to Host
                    FirebaseService::sendToUser(
                        $host,
                        "New Lead Received ⚡",
                        "{$user->name} unlocked contact details for '{$room->title}'. Tap to view lead details.",
                        ['type' => 'lead_received', 'room_id' => (string) $room->id],
                        $hostRoute
                    );

                    // Email to Host (Owner / Broker)
                    Mail::to($host->email)->send(new BrandedMessageMail(
                        "New Lead Alert: Contact Unlocked for {$room->title} ⚡",
                        "New Lead Interested in Your Property",
                        "A prospective tenant has unlocked contact details for your listing '{$room->title}' on ApnaNest. Please reach out to them promptly!",
                        "New Lead Alert",
                        "View Lead Details",
                        $hostRoute,
                        [
                            'Tenant Name'  => $user->name,
                            'Tenant Phone' => $user->phone ?? 'N/A',
                            'Tenant Email' => $user->email ?? 'N/A',
                            'Property'     => $room->title,
                            'Unlocked At'  => now()->format('d M Y, h:i A'),
                        ],
                        'success',
                        'Pro tip: Replying or calling leads within 15 minutes increases closing success rates!'
                    ));
                } catch (\Exception $hostMailEx) {
                    Log::warning("Lead alert email to host failed: " . $hostMailEx->getMessage());
                }
            }

        } catch (\Exception $e) {
            Log::error("NotificationService notifyContactUnlocked error: " . $e->getMessage());
        }
    }

    /**
     * Notify User/Owner via bell + Firebase push + email when payment succeeds.
     */
    public static function notifyPaymentSuccess(User $user, Payment $payment, ?Room $room = null): void
    {
        try {
            $paymentLabel = ucfirst($payment->type);
            $amountLabel  = '₹' . number_format($payment->amount, 2);

            // 1. Bell icon notification
            try {
                UserNotification::send(
                    $user->id,
                    'payment_success',
                    "Payment Successful: {$amountLabel}",
                    "Your {$paymentLabel} payment of {$amountLabel} was received successfully.",
                    null,
                    'fa-credit-card'
                );
            } catch (\Exception $e) {
                Log::warning("Bell notification for payment failed: " . $e->getMessage());
            }

            // 2. Firebase Push Notification
            FirebaseService::sendToUser(
                $user,
                "Payment Successful ✅",
                "{$amountLabel} received for {$paymentLabel}. Thank you!",
                ['type' => 'payment_success', 'amount' => (string) $payment->amount]
            );

            // 3. Email Receipt
            if ($user && $user->email) {
                try {
                    $details = [
                        'Transaction ID' => $payment->transaction_id ?: $payment->gateway_order_id ?: "PAY-{$payment->id}",
                        'Payment Type'   => $paymentLabel,
                        'Amount Paid'    => $amountLabel,
                        'Payment Mode'   => ucfirst($payment->gateway ?? 'Online'),
                        'Date'           => now()->format('d M Y, h:i A'),
                    ];
                    if ($room) {
                        $details['Related Room'] = $room->title;
                    }
                    Mail::to($user->email)->send(new BrandedMessageMail(
                        "Payment Receipt: {$amountLabel} - ApnaNest",
                        "Payment Received Successfully",
                        "Thank you for your payment. We have processed your transaction successfully. Below is your payment receipt.",
                        "Payment Receipt",
                        "View Account",
                        route('home'),
                        $details,
                        'success'
                    ));
                } catch (\Exception $mailEx) {
                    Log::warning("Payment receipt email failed: " . $mailEx->getMessage());
                }
            }

            // 4. Admin Panel Notification, Firebase Push & Email Alert
            try {
                AdminNotification::send(
                    'payment_received',
                    'New Payment Received',
                    "Payment of {$amountLabel} received from {$user->name} ({$user->role}) for {$paymentLabel}",
                    route('admin.payments.index'),
                    'fa-credit-card'
                );

                // Admin Firebase Push
                FirebaseService::sendToAdmins(
                    "New Payment Received 💰",
                    "{$amountLabel} from {$user->name} ({$user->role}) for {$paymentLabel}.",
                    ['type' => 'payment_received', 'amount' => (string) $payment->amount],
                    route('admin.payments.index')
                );

                $adminEmail = self::getAdminEmail();
                if ($adminEmail) {
                    Mail::to($adminEmail)->send(new BrandedMessageMail(
                        "Payment Received: {$amountLabel} from {$user->name}",
                        "New Payment Received Successfully",
                        "A payment of {$amountLabel} was successfully processed on ApnaNest from {$user->name} ({$user->role}) for {$paymentLabel}.",
                        "Payment Notification",
                        "View Payments",
                        route('admin.payments.index'),
                        [
                            'Customer'       => "{$user->name} ({$user->email})",
                            'Role'           => ucfirst($user->role),
                            'Amount'         => $amountLabel,
                            'Payment For'    => $paymentLabel,
                            'Transaction ID' => $payment->transaction_id ?: $payment->gateway_order_id ?: "PAY-{$payment->id}",
                            'Date'           => now()->format('d M Y, h:i A'),
                        ],
                        'success'
                    ));
                }
            } catch (\Exception $adminEx) {
                Log::warning("Admin notification for payment failed: " . $adminEx->getMessage());
            }

        } catch (\Exception $e) {
            Log::error("NotificationService notifyPaymentSuccess error: " . $e->getMessage());
        }
    }

    /**
     * Notify Owner when their room listing is approved.
     */
    public static function notifyRoomApproved(Room $room): void
    {
        try {
            $room->loadMissing(['owner', 'broker']);
            $host = $room->listing_type === 'broker' ? ($room->broker ?: ($room->owner ?? User::find($room->user_id))) : ($room->owner ?? User::find($room->user_id));
            if (!$host) return;

            // Bell notification
            UserNotification::send(
                $host->id,
                'room_approved',
                "Room Approved: {$room->title}",
                "Your room listing '{$room->title}' has been approved and is now live on ApnaNest!",
                route('rooms.show', $room->slug),
                'fa-check-circle'
            );

            // Firebase Push
            FirebaseService::sendToUser(
                $host,
                "Room Approved ✅",
                "'{$room->title}' is now live! Tenants can find it.",
                ['type' => 'room_approved', 'room_slug' => $room->slug ?? ''],
                route('rooms.show', $room->slug)
            );

        } catch (\Exception $e) {
            Log::warning("Bell/Firebase notification for room approved failed: " . $e->getMessage());
        }
    }

    /**
     * Notify Owner when their room listing is rejected.
     */
    public static function notifyRoomRejected(Room $room, string $reasons = ''): void
    {
        try {
            $room->loadMissing(['owner', 'broker']);
            $host = $room->listing_type === 'broker' ? ($room->broker ?: ($room->owner ?? User::find($room->user_id))) : ($room->owner ?? User::find($room->user_id));
            if (!$host) return;

            $msg = "Your room listing '{$room->title}' was not approved." . ($reasons ? " Reason: {$reasons}" : ' Please review and resubmit.');

            $editUrl = $host->role === 'broker' ? route('agent.rooms.edit', $room->slug) : route('owner.rooms.edit', $room->slug);

            // Bell notification
            UserNotification::send(
                $host->id,
                'room_rejected',
                "Room Rejected: {$room->title}",
                $msg,
                $editUrl,
                'fa-times-circle'
            );

            // Firebase Push
            FirebaseService::sendToUser(
                $host,
                "Room Needs Revision ⚠️",
                "'{$room->title}' was not approved. Tap to review.",
                ['type' => 'room_rejected', 'room_slug' => $room->slug ?? ''],
                $editUrl
            );

        } catch (\Exception $e) {
            Log::warning("Bell/Firebase notification for room rejected failed: " . $e->getMessage());
        }
    }

    /**
     * Notify User when their complaint ticket is updated by admin.
     */
    public static function notifyComplaintUpdated(int $userId, string $ticketNumber, string $status, string $complaintRoute): void
    {
        try {
            $statusLabel = ucfirst(str_replace('_', ' ', $status));

            // Bell notification
            UserNotification::send(
                $userId,
                'complaint_update',
                "Complaint Update: #{$ticketNumber}",
                "Your support ticket #{$ticketNumber} status has been updated to: {$statusLabel}.",
                $complaintRoute,
                'fa-headset'
            );

            // Firebase Push & Email Notification
            $user = User::find($userId);
            if ($user) {
                FirebaseService::sendToUser(
                    $user,
                    "Support Ticket Updated 🎧",
                    "Ticket #{$ticketNumber} is now: {$statusLabel}. Tap to view.",
                    ['type' => 'complaint_update', 'ticket' => $ticketNumber],
                    $complaintRoute
                );

                if ($user->email) {
                    try {
                        Mail::to($user->email)->send(new BrandedMessageMail(
                            "Support Ticket Update: #{$ticketNumber} ({$statusLabel})",
                            "Support Ticket Status Updated",
                            "Your support ticket #{$ticketNumber} status on ApnaNest has been updated to {$statusLabel}. You can view the full details and response by clicking below.",
                            "Support Ticket Update",
                            "View Ticket Details",
                            $complaintRoute,
                            [
                                'Ticket Number' => "#{$ticketNumber}",
                                'Status'        => $statusLabel,
                                'Updated At'    => now()->format('d M Y, h:i A'),
                            ],
                            in_array(strtolower($status), ['resolved', 'closed'], true) ? 'success' : 'primary'
                        ));
                    } catch (\Exception $mailEx) {
                        Log::warning("Complaint status email failed: " . $mailEx->getMessage());
                    }
                }
            }

        } catch (\Exception $e) {
            Log::warning("Bell/Firebase notification for complaint update failed: " . $e->getMessage());
        }
    }

    /**
     * Notify newly registered User/Owner/Broker with a Welcome email and bell notification.
     */
    public static function notifyWelcome(User $user): void
    {
        try {
            $roleLabel = ucfirst($user->role);
            $actionUrl = match ($user->role) {
                'broker' => route('agent.dashboard'),
                'owner'  => route('owner.dashboard'),
                'colony_owner' => route('colony-owner.dashboard'),
                default  => route('home'),
            };

            // 1. Bell notification to User
            try {
                UserNotification::send(
                    $user->id,
                    'welcome',
                    "Welcome to ApnaNest, {$user->name}! 🎉",
                    "Thank you for registering on ApnaNest. Explore verified properties or list your own spaces easily.",
                    $actionUrl,
                    'fa-user-check'
                );
            } catch (\Exception $e) {
                Log::warning("Welcome bell notification failed: " . $e->getMessage());
            }

            // 2. Firebase Push Notification to User
            FirebaseService::sendToUser(
                $user,
                "Welcome to ApnaNest! 🎉",
                "Thank you for joining ApnaNest. Tap to explore verified properties!",
                ['type' => 'welcome'],
                $actionUrl
            );

            // 3. Welcome Email to User
            if ($user->email) {
                try {
                    Mail::to($user->email)->send(new BrandedMessageMail(
                        "Welcome to ApnaNest! 🎉",
                        "Welcome to ApnaNest, {$user->name}",
                        "Thank you for joining ApnaNest — your trusted real estate & property listing platform. We are thrilled to have you onboard as a {$roleLabel}!",
                        "Account Created",
                        "Go to My Dashboard",
                        $actionUrl,
                        [
                            'Account Name' => $user->name,
                            'Email'        => $user->email,
                            'Role'         => $roleLabel,
                            'Status'       => 'Active',
                        ],
                        'primary',
                        'Need help getting started? Contact our support team anytime from your account dashboard.'
                    ));
                } catch (\Exception $mailEx) {
                    Log::warning("Welcome email failed: " . $mailEx->getMessage());
                }
            }

            // 4. Admin Bell Notification — new user registered
            try {
                $adminUrl = route('admin.members.index');
                AdminNotification::send(
                    'new_user_registration',
                    "New {$roleLabel} Registered: {$user->name}",
                    "New user '{$user->name}' ({$user->email}) registered as {$roleLabel} on ApnaNest.",
                    $adminUrl,
                    'fa-user-plus'
                );
            } catch (\Exception $adminEx) {
                Log::warning("Admin new-user bell notification failed: " . $adminEx->getMessage());
            }

            // 5. Admin Firebase Push — new user registered
            try {
                FirebaseService::sendToAdmins(
                    "New {$roleLabel} Registered 👤",
                    "{$user->name} ({$user->email}) joined ApnaNest as {$roleLabel}.",
                    ['type' => 'new_user_registration', 'user_id' => (string) $user->id],
                    route('admin.members.index')
                );
            } catch (\Exception $fbEx) {
                Log::warning("Admin Firebase push for new user failed: " . $fbEx->getMessage());
            }

        } catch (\Exception $e) {
            Log::error("NotificationService notifyWelcome error: " . $e->getMessage());
        }
    }

    /**
     * Notify Admin when a new broker / agent registers and is pending review
     */
    public static function notifyAdminNewBrokerRegistered(User $broker): void
    {
        try {
            if (!$broker->isBroker()) return;

            $agency = $broker->agency_name ? " (Agency: {$broker->agency_name})" : "";
            $contact = $broker->phone ?: ($broker->email ?: 'N/A');
            $actionUrl = route('admin.brokers.show', $broker->id);

            // 1. Admin In-app notification
            AdminNotification::send(
                'new_broker_registration',
                "New Agent Registered: {$broker->name}",
                "New broker application received from {$broker->name}{$agency}. Contact: {$contact}. Pending admin verification & approval.",
                $actionUrl,
                'fa-user-tie'
            );

            // 2. Admin Firebase Push
            try {
                FirebaseService::sendToAdmins(
                    "New Agent Application 👔",
                    "{$broker->name}{$agency} registered as broker. Pending verification.",
                    ['type' => 'new_broker_registration', 'broker_id' => (string) $broker->id],
                    $actionUrl
                );
            } catch (\Exception $fbEx) {
                Log::warning("Admin Firebase push for new broker failed: " . $fbEx->getMessage());
            }

            // 3. Admin Email alert
            $adminEmail = self::getAdminEmail();
            if ($adminEmail) {
                try {
                    Mail::to($adminEmail)->send(new BrandedMessageMail(
                        "New Agent Application Pending Review: {$broker->name} 👔",
                        "New Broker Registration Received",
                        "A new broker/agent '{$broker->name}' has registered on ApnaNest and is awaiting your verification and account approval.",
                        "Broker Application",
                        "Review & Approve Agent",
                        $actionUrl,
                        [
                            'Agent Name'       => $broker->name,
                            'Email'            => $broker->email ?? 'N/A',
                            'Phone'            => $broker->phone ?? 'N/A',
                            'Agency Name'      => $broker->agency_name ?? 'Individual Agent',
                            'License Number'   => $broker->agency_license_no ?? 'N/A',
                            'Registration Date'=> now()->format('d M Y, h:i A'),
                            'Status'           => 'Pending Admin Verification',
                        ],
                        'primary',
                        'You can approve, reject, or request further agency verification from the Broker Management panel.'
                    ));
                } catch (\Exception $mailEx) {
                    Log::warning("Admin new broker email failed: " . $mailEx->getMessage());
                }
            }
        } catch (\Exception $e) {
            Log::error("NotificationService notifyAdminNewBrokerRegistered error: " . $e->getMessage());
        }
    }

    /**
     * Notify Admin when a new property listing is submitted for review.
     */
    public static function notifyAdminNewPropertySubmitted(Room $room): void
    {
        try {
            $host = $room->owner ?? User::find($room->user_id);
            $hostName = $host ? $host->name : 'User';
            $roleLabel = $host ? ucfirst($host->role) : 'Owner';
            $actionUrl = route('admin.rooms.show', $room->id);
            $reviewStatus = 'Pending Admin review. Any applicable listing fee is handled separately.';

            // 1. Admin In-app notification
            AdminNotification::send(
                'room_posted',
                "New Property Listed: {$room->title}",
                "New property '{$room->title}' submitted in " . ($room->city ?: 'Unknown') . " by {$roleLabel} {$hostName}. {$reviewStatus}",
                $actionUrl,
                'fa-building'
            );

            // 2. Admin Firebase Push
            try {
                FirebaseService::sendToAdmins(
                    "New Property Listed 🏠",
                    "'{$room->title}' in " . ($room->city ?: 'Unknown') . " by {$hostName}. {$reviewStatus}",
                    ['type' => 'room_posted', 'room_id' => (string) $room->id],
                    $actionUrl
                );
            } catch (\Exception $fbEx) {
                Log::warning("Admin Firebase push for new property failed: " . $fbEx->getMessage());
            }

            // 3. Admin Email alert
            $adminEmail = self::getAdminEmail();
            if ($adminEmail) {
                try {
                    Mail::to($adminEmail)->send(new BrandedMessageMail(
                        "New Property Pending Review: {$room->title} 🏠",
                        "New Property Listing Submitted",
                        "A new property listing '{$room->title}' was submitted by {$roleLabel} '{$hostName}'. {$reviewStatus}",
                        "Property Review",
                        "Review Property Listing",
                        $actionUrl,
                        [
                            'Property Title' => $room->title,
                            'Posted By'      => "{$hostName} ({$roleLabel})",
                            'City'           => $room->city ?? 'N/A',
                            'Rent / Price'   => '₹' . number_format($room->rent ?? 0, 2),
                            'Submitted At'   => now()->format('d M Y, h:i A'),
                            'Status'         => 'Pending Admin Approval',
                        ],
                        'primary',
                        'Approve or reject this listing from the Admin Room Management panel.'
                    ));
                } catch (\Exception $mailEx) {
                    Log::warning("Admin new property email alert failed: " . $mailEx->getMessage());
                }
            }
        } catch (\Exception $e) {
            Log::error("NotificationService notifyAdminNewPropertySubmitted error: " . $e->getMessage());
        }
    }

    /**
     * Notify Admin when a new Colony / Township is submitted by its Colony Owner for verification.
     */
    public static function notifyAdminNewColonySubmitted(\App\Models\Colony $colony): void
    {
        try {
            $creator = $colony->user ?? User::find($colony->user_id);
            $creatorName = $creator ? $creator->name : 'Colony Owner';
            $actionUrl = route('admin.colonies.show', $colony->id);

            // 1. Admin in-app bell notification
            AdminNotification::send(
                'colony_submitted',
                "New Colony Pending Verification: {$colony->name}",
                "Colony showcase '{$colony->name}' in {$colony->city} submitted by {$creatorName}. Pending admin verification and review.",
                $actionUrl,
                'fa-city'
            );

            // 2. Admin Firebase Push
            try {
                FirebaseService::sendToAdmins(
                    "New Colony Submitted 🏘️",
                    "{$colony->name} ({$colony->city}) submitted by {$creatorName}. Tap to review.",
                    ['type' => 'colony_submitted', 'colony_id' => (string) $colony->id],
                    $actionUrl
                );
            } catch (\Exception $fbEx) {
                Log::warning("Admin Firebase push for new colony failed: " . $fbEx->getMessage());
            }

            // 3. Admin Email Alert
            $adminEmail = self::getAdminEmail();
            if ($adminEmail) {
                try {
                    Mail::to($adminEmail)->send(new BrandedMessageMail(
                        "New Colony Pending Review: {$colony->name} 🏘️",
                        "New Colony / Society Showcase Submitted",
                        "A new colony showcase '{$colony->name}' was submitted by {$creatorName} and is awaiting your review and approval.",
                        "Colony Verification",
                        "Review Colony Showcase",
                        $actionUrl,
                        [
                            'Colony Name'    => $colony->name,
                            'Developer'      => $colony->developer_name ?? 'N/A',
                            'City / Area'    => ($colony->locality ? "{$colony->locality}, " : '') . ($colony->city ?? 'N/A'),
                            'Project Type'   => ucfirst(str_replace('_', ' ', $colony->project_type ?? 'plotted_development')),
                            'Submitted By'   => $creatorName,
                            'Submitted At'   => now()->format('d M Y, h:i A'),
                            'Status'         => 'Pending Verification',
                        ],
                        'primary',
                        'Approve or manage this colony showcase from the Admin Colonies panel.'
                    ));
                } catch (\Exception $mailEx) {
                    Log::warning("Admin new colony email alert failed: " . $mailEx->getMessage());
                }
            }
        } catch (\Exception $e) {
            Log::error("NotificationService notifyAdminNewColonySubmitted error: " . $e->getMessage());
        }
    }

    /**
     * Notify Broker when their account verification status is updated (Approved, Rejected, Suspended).
     */
    public static function notifyBrokerStatusChanged(User $broker, string $status, ?string $reason = null): void
    {
        try {
            if (!$broker->isBroker()) return;

            $statusLabel = ucfirst($status);

            $subject = match ($status) {
                'approved'  => "Broker Verification Approved! 🎉",
                'rejected'  => "Broker Verification Status Update ⚠️",
                'suspended' => "Broker Account Suspended ⚠️",
                default     => "Broker Account Status Updated",
            };

            $heading = match ($status) {
                'approved'  => "Your Broker Account is Verified",
                'rejected'  => "Verification Status Update",
                'suspended' => "Account Suspended",
                default     => "Broker Status Updated: {$statusLabel}",
            };

            $bodyText = match ($status) {
                'approved'  => "Congratulations! Your broker verification and agency profile have been approved by admin. You can now post and manage property listings.",
                'rejected'  => "Your broker verification application could not be approved at this time." . ($reason ? " Reason: {$reason}" : " Please update your agency details and re-submit for review."),
                'suspended' => "Your broker account has been temporarily suspended by admin. Please contact support if you believe this is an error.",
                default     => "Your broker account status has been updated to {$statusLabel}.",
            };

            $actionUrl = match ($status) {
                'approved' => route('agent.dashboard'),
                default    => route('agent.pending'),
            };

            // 1. Bell notification
            try {
                UserNotification::send(
                    $broker->id,
                    'broker_status',
                    $heading,
                    $bodyText,
                    $actionUrl,
                    $status === 'approved' ? 'fa-check-circle' : 'fa-exclamation-circle'
                );
            } catch (\Exception $e) {
                Log::warning("Broker status bell notification failed: " . $e->getMessage());
            }

            // 2. Firebase Push
            FirebaseService::sendToUser(
                $broker,
                $heading,
                $bodyText,
                ['type' => 'broker_status', 'status' => $status],
                $actionUrl
            );

            // 3. Email Notification
            if ($broker->email) {
                try {
                    $details = [
                        'Broker Name'  => $broker->name,
                        'Agency Name'  => $broker->agency_name ?? 'N/A',
                        'New Status'   => $statusLabel,
                        'Updated Date' => now()->format('d M Y, h:i A'),
                    ];
                    if ($reason) {
                        $details['Reason / Notes'] = $reason;
                    }

                    Mail::to($broker->email)->send(new BrandedMessageMail(
                        $subject,
                        $heading,
                        $bodyText,
                        "Broker Account Update",
                        $status === 'approved' ? "Go to Agent Dashboard" : "View Account Status",
                        $actionUrl,
                        $details,
                        $status === 'approved' ? 'success' : 'danger',
                        $status === 'rejected' ? 'You can update your agency details and license information from your profile.' : null
                    ));
                } catch (\Exception $mailEx) {
                    Log::warning("Broker status email failed: " . $mailEx->getMessage());
                }
            }
        } catch (\Exception $e) {
            Log::error("NotificationService notifyBrokerStatusChanged error: " . $e->getMessage());
        }
    }

    /**
     * Notify subscriber when they join newsletter.
     */
    public static function notifyNewsletterSubscribed(string $email): void
    {
        try {
            if (!$email) return;

            Mail::to($email)->send(new BrandedMessageMail(
                "Welcome to ApnaNest Newsletter! 📩",
                "Thank You for Subscribing!",
                "You have successfully subscribed to the ApnaNest newsletter. You will now receive regular updates on trending properties, real estate market insights, and exclusive offers.",
                "Newsletter Subscription",
                "Explore Properties",
                route('home'),
                [
                    'Subscribed Email' => $email,
                    'Date'             => now()->format('d M Y'),
                ],
                'primary',
                'You can unsubscribe at any time using the link in our emails.'
            ));
        } catch (\Exception $e) {
            Log::warning("Newsletter subscription email failed: " . $e->getMessage());
        }
    }

    /**
     * Notify Broker when their listing credits are low (<= 1 credit remaining).
     */
    public static function notifyLowListingCredits(User $broker, int $remainingCredits): void
    {
        try {
            if (!$broker || !$broker->email) return;

            $actionUrl = route('agent.dashboard');

            // 1. Bell notification
            try {
                UserNotification::send(
                    $broker->id,
                    'low_credits',
                    "Low Listing Credits Warning ⚠️",
                    "You have only {$remainingCredits} listing credit(s) remaining. Top-up credits to continue posting.",
                    $actionUrl,
                    'fa-exclamation-triangle'
                );
            } catch (\Exception $e) {
                Log::warning("Low credit bell notification failed: " . $e->getMessage());
            }

            // 2. Firebase Push Notification
            FirebaseService::sendToUser(
                $broker,
                "Low Listing Credits ⚠️",
                "Only {$remainingCredits} credit(s) remaining. Tap to top-up!",
                ['type' => 'low_credits', 'credits' => (string) $remainingCredits],
                $actionUrl
            );

            // 2. Email Notification
            Mail::to($broker->email)->send(new BrandedMessageMail(
                "Action Required: Low Property Listing Credits ⚠️",
                "Listing Credits Running Low",
                "Your account has only {$remainingCredits} listing credit(s) remaining. Top-up your credits now to ensure uninterrupted listing submission.",
                "Credit Warning",
                "Buy Listing Credits",
                $actionUrl,
                [
                    'Broker Name'        => $broker->name,
                    'Remaining Credits' => (string)$remainingCredits,
                    'Status'            => 'Low Balance',
                ],
                'warning',
                'Credits can be purchased instantly via your agent dashboard.'
            ));
        } catch (\Exception $e) {
            Log::error("NotificationService notifyLowListingCredits error: " . $e->getMessage());
        }
    }

    /**
     * Notify Broker when a tenant posts an approved rating/review on their profile.
     */
    public static function notifyBrokerReviewReceived(User $broker, $review): void
    {
        try {
            if (!$broker || !$broker->email) return;

            $reviewerName = $review->user->name ?? 'A Tenant';
            $ratingStars  = str_repeat('⭐', (int) ($review->rating ?? 5));
            $actionUrl    = route('agent.dashboard');

            // 1. Bell notification
            try {
                UserNotification::send(
                    $broker->id,
                    'broker_review',
                    "New Review Received ({$ratingStars}) ⭐",
                    "{$reviewerName} rated you {$review->rating}/5 stars on ApnaNest.",
                    $actionUrl,
                    'fa-star'
                );
            } catch (\Exception $e) {
                Log::warning("Broker review bell notification failed: " . $e->getMessage());
            }

            // 2. Firebase Push Notification
            FirebaseService::sendToUser(
                $broker,
                "New Review Received ⭐",
                "{$reviewerName} rated you {$review->rating}/5 stars on ApnaNest.",
                ['type' => 'broker_review'],
                $actionUrl
            );

            // 2. Email Notification
            Mail::to($broker->email)->send(new BrandedMessageMail(
                "New Tenant Review & Rating Received! {$ratingStars}",
                "You Received a New Review!",
                "A tenant has published a review on your broker profile on ApnaNest. Positive reviews build trust and attract more leads!",
                "New Client Review",
                "View My Profile Reviews",
                $actionUrl,
                [
                    'Reviewer' => $reviewerName,
                    'Rating'   => "{$review->rating} / 5 Stars ({$ratingStars})",
                    'Review'   => $review->comment ?: 'No written comment.',
                    'Date'     => now()->format('d M Y'),
                ],
                'success'
            ));
        } catch (\Exception $e) {
            Log::error("NotificationService notifyBrokerReviewReceived error: " . $e->getMessage());
        }
    }

    /**
     * Notify Owner or Broker when a property listing is submitted for review.
     */
    public static function notifyPropertySubmitted(User $host, Room $room): void
    {
        try {
            if (!$host || !$host->email) return;

            $actionUrl = ($host->role === 'broker') ? route('agent.properties') : route('owner.rooms.index');
            $submissionMessage = "Your listing '{$room->title}' was submitted and is pending Admin approval.";
            $emailStatus = 'Pending Approval';

            // 1. Bell notification
            try {
                UserNotification::send(
                    $host->id,
                    'property_submitted',
                    "Property Submitted: {$room->title}",
                    $submissionMessage,
                    $actionUrl,
                    'fa-file-upload'
                );
            } catch (\Exception $e) {
                Log::warning("Property submitted bell notification failed: " . $e->getMessage());
            }

            // 2. Firebase Push Notification
            FirebaseService::sendToUser(
                $host,
                "Property Submitted 📝",
                $submissionMessage,
                ['type' => 'property_submitted', 'room_id' => (string) $room->id],
                $actionUrl
            );

            // 3. Email Notification
            Mail::to($host->email)->send(new BrandedMessageMail(
                "Property Submitted for Approval: {$room->title} 📝",
                "Property Listing Submitted Successfully",
                "Your property listing '{$room->title}' has been received and is pending review by the ApnaNest team. Any applicable listing fee is handled separately.",
                "Listing Submitted",
                "View My Properties",
                $actionUrl,
                [
                    'Property Title' => $room->title,
                    'City'           => $room->city ?? 'N/A',
                    'Price'          => '₹' . number_format($room->rent ?? 0, 2),
                    'Status'         => $emailStatus,
                ],
                'primary',
                'You will receive an email notification as soon as your listing is approved and goes live.'
            ));
        } catch (\Exception $e) {
            Log::error("NotificationService notifyPropertySubmitted error: " . $e->getMessage());
        }
    }

    /**
     * Notify User when they submit a new complaint / support ticket, and notify Admin.
     */
    public static function notifyComplaintSubmitted(User $user, $complaint): void
    {
        try {
            if (!$user) return;

            $ticketNumber = $complaint->ticket_number ?? "TKT-{$complaint->id}";
            $userActionUrl = route('complaints.show', $complaint->id);
            $adminUrl     = route('admin.complaints.show', $complaint->id);

            // 1. User Bell notification
            try {
                UserNotification::send(
                    $user->id,
                    'complaint_submitted',
                    "Complaint Submitted: #{$ticketNumber} 🎫",
                    "Your complaint #{$ticketNumber} has been received and is being reviewed by our support team.",
                    $userActionUrl,
                    'fa-headset'
                );
            } catch (\Exception $e) {
                Log::warning("Complaint submission bell notification failed: " . $e->getMessage());
            }

            // 2. User Firebase Push Notification
            FirebaseService::sendToUser(
                $user,
                "Complaint Ticket Submitted 🎫",
                "Ticket #{$ticketNumber} received and under review.",
                ['type' => 'complaint_submitted', 'ticket' => (string) $ticketNumber],
                $userActionUrl
            );

            // 3. User Confirmation Email
            if ($user->email) {
                try {
                    Mail::to($user->email)->send(new BrandedMessageMail(
                        "Complaint Ticket Received: #{$ticketNumber} 🎫",
                        "Complaint Ticket Received",
                        "Thank you for contacting ApnaNest Support. We have received your complaint ticket (#{$ticketNumber}). Our dedicated support team is currently reviewing your issue and will get back to you shortly.",
                        "Support Ticket Acknowledgement",
                        "View Ticket Status",
                        $userActionUrl,
                        [
                            'Ticket Number' => "#{$ticketNumber}",
                            'Subject'       => $complaint->subject ?? 'N/A',
                            'Category'      => ucfirst($complaint->category ?? 'General'),
                            'Status'        => 'Submitted (Under Review)',
                            'Submitted At'  => now()->format('d M Y, h:i A'),
                        ],
                        'primary',
                        'We aim to respond to all support queries within 24 hours.'
                    ));
                } catch (\Exception $userMailEx) {
                    Log::warning("User complaint email failed: " . $userMailEx->getMessage());
                }
            }

            // 4. Admin In-App Bell Notification
            try {
                AdminNotification::send(
                    'complaint_submitted',
                    "New Complaint: #{$ticketNumber}",
                    "Ticket #{$ticketNumber} submitted by {$user->name}. Subject: " . \Illuminate\Support\Str::limit($complaint->subject ?? 'N/A', 40),
                    $adminUrl,
                    'fa-shield-halved'
                );
            } catch (\Exception $adminEx) {
                Log::warning("Admin complaint notification failed: " . $adminEx->getMessage());
            }

            // 5. Admin Firebase Push Notification
            FirebaseService::sendToAdmins(
                "New Support Ticket #{$ticketNumber} ⚠️",
                "Submitted by {$user->name}: " . \Illuminate\Support\Str::limit($complaint->subject ?? 'N/A', 40),
                ['type' => 'complaint_submitted', 'ticket' => (string) $ticketNumber],
                $adminUrl
            );

            // 6. Admin Email Alert
            $adminEmail = self::getAdminEmail();
            if ($adminEmail) {
                try {
                    Mail::to($adminEmail)->send(new BrandedMessageMail(
                        "New Support Ticket Needs Review: #{$ticketNumber} ⚠️",
                        "New Customer Support Ticket Filed",
                        "A user has submitted a new complaint ticket (#{$ticketNumber}). Please review the details and assign or resolve it promptly.",
                        "Support Ticket",
                        "Review Complaint Ticket",
                        $adminUrl,
                        [
                            'Ticket Number' => "#{$ticketNumber}",
                            'Complainant'   => "{$user->name} ({$user->email})",
                            'Category'      => ucfirst($complaint->category ?? 'General'),
                            'Subject'       => $complaint->subject ?? 'N/A',
                            'Submitted At'  => now()->format('d M Y, h:i A'),
                        ],
                        'warning',
                        'Maintain rapid response times to preserve customer satisfaction.'
                    ));
                } catch (\Exception $adminMailEx) {
                    Log::warning("Admin complaint email alert failed: " . $adminMailEx->getMessage());
                }
            }

        } catch (\Exception $e) {
            Log::error("NotificationService notifyComplaintSubmitted error: " . $e->getMessage());
        }
    }

    /**
     * Notify User when they receive a Referral or Bonus Free Contact Unlock Credit.
     */
    public static function notifyReferralBonusReceived(User $user, int $credits = 1, ?string $reason = null): void
    {
        try {
            if (!$user || !$user->email) return;

            $actionUrl = route('home');
            $reasonText = $reason ?: 'A friend joined ApnaNest using your referral code!';

            // 1. Bell notification
            try {
                UserNotification::send(
                    $user->id,
                    'referral_bonus',
                    "Free Unlock Bonus Received! 🎁",
                    "{$reasonText} You received {$credits} Free Contact Unlock Credit(s).",
                    $actionUrl,
                    'fa-gift'
                );
            } catch (\Exception $e) {
                Log::warning("Referral bonus bell notification failed: " . $e->getMessage());
            }

            // 2. Firebase Push
            FirebaseService::sendToUser(
                $user,
                "Free Contact Credit Earned! 🎁",
                "{$reasonText} You have +{$credits} Free Unlock Credit(s) available.",
                ['type' => 'referral_bonus'],
                $actionUrl
            );

            // 3. Email Notification
            Mail::to($user->email)->send(new BrandedMessageMail(
                "Congratulations! Free Contact Unlock Credit Received 🎁",
                "Free Contact Credit Added to Your Account!",
                "Great news! You have earned {$credits} Free Contact Unlock Credit(s) on ApnaNest. {$reasonText}",
                "Bonus Reward",
                "Explore & Unlock Properties",
                $actionUrl,
                [
                    'Bonus Credit'        => "+{$credits} Free Unlock(s)",
                    'Total Free Unlocks' => (string) ($user->free_unlocks ?? 1),
                    'Reason'             => $reasonText,
                ],
                'success',
                'Use your free credits to instantly unlock owner phone numbers for any verified property listing on ApnaNest!'
            ));
        } catch (\Exception $e) {
            Log::error("NotificationService notifyReferralBonusReceived error: " . $e->getMessage());
        }
    }

    /**
     * Notify all users who saved this property in their Wishlist when the price/rent drops.
     */
    public static function notifyPriceDrop(Room $room, float $oldPrice, float $newPrice): void
    {
        try {
            $wishlists = \App\Models\Wishlist::where('room_id', $room->id)->with('user')->get();
            if ($wishlists->isEmpty()) {
                return;
            }

            $isRent = $room->isForSell() ? false : true;
            $unit = $isRent ? '/month' : '';
            $formattedOld = '₹' . number_format($oldPrice) . $unit;
            $formattedNew = '₹' . number_format($newPrice) . $unit;

            $title = "Price Drop Alert: {$room->title}";
            $message = "Good news! Price for '{$room->title}' in {$room->city} dropped from {$formattedOld} to {$formattedNew}. Check it out now!";
            $actionUrl = route('rooms.show', $room->slug ?: $room->id);

            foreach ($wishlists as $wishlist) {
                $user = $wishlist->user;
                if (!$user) {
                    continue;
                }

                // 1. In-app Bell Notification
                try {
                    UserNotification::send(
                        $user->id,
                        'price_drop',
                        $title,
                        $message,
                        $actionUrl,
                        'fa-arrow-trend-down'
                    );
                } catch (\Exception $e) {
                    Log::warning("Price drop bell notification failed for user {$user->id}: " . $e->getMessage());
                }

                // 2. Firebase Push Notification
                try {
                    FirebaseService::sendToUser(
                        $user,
                        "Price Drop Alert! 📉",
                        "Price reduced to {$formattedNew} for '{$room->title}'. Don't miss out!",
                        ['type' => 'price_drop', 'room_id' => (string) $room->id, 'room_slug' => $room->slug ?? ''],
                        $actionUrl
                    );
                } catch (\Exception $e) {
                    // Push notification exception handled silently
                }

                // 3. Email Notification
                if ($user->email) {
                    try {
                        Mail::to($user->email)->send(new BrandedMessageMail(
                            "Price Drop Alert: {$room->title} 📉",
                            "Price Reduced on a Property You Saved!",
                            "Good news! The price for a property saved in your ApnaNest Wishlist has just been reduced.<br><br>Original Price: <del style='color:#ef4444;'>{$formattedOld}</del><br>New Price: <strong style='color:#059669; font-size:18px;'>{$formattedNew}</strong>",
                            "Price Drop",
                            "View Property Details",
                            $actionUrl,
                            [
                                'Property Title' => $room->title,
                                'Previous Price' => $formattedOld,
                                'New Price'      => $formattedNew,
                                'Location'       => $room->city ?? 'N/A',
                            ],
                            'success',
                            'Properties with reduced prices tend to get booked quickly. Contact the property owner today!'
                        ));
                    } catch (\Exception $e) {
                        Log::warning("Price drop email failed for user {$user->id}: " . $e->getMessage());
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error("NotificationService notifyPriceDrop error: " . $e->getMessage());
        }
    }

    /**
     * Notify the Colony Owner and Admin when a new Colony/Township lead is submitted.
     */
    public static function notifyColonyLeadReceived(\App\Models\Colony $colony, \App\Models\ColonyEnquiry $enquiry): void
    {
        try {
            $colony->loadMissing('user');
            $owner = $colony->user;

            $intentLabel = match($enquiry->intent) {
                'site_visit'  => 'Site Visit Request',
                'price_quote' => 'Price Quote Request',
                'callback'    => 'Call Request',
                default       => 'Brochure Enquiry',
            };

            // Colony enquiries belong to the Colony Owner module.
            if ($owner && $owner->role === 'colony_owner') {
                try {
                    UserNotification::send(
                        $owner->id,
                        'colony_lead',
                        "New Township Lead: {$colony->name}",
                        "{$enquiry->name} ({$enquiry->phone}) enquired for '{$colony->name}' [{$intentLabel}].",
                        route('colony-owner.colonies.leads', ['colony_id' => $colony->id]),
                        'fa-user-tag'
                    );
                } catch (\Exception $e) {
                        Log::warning("Colony Owner lead notification failed: " . $e->getMessage());
                }

                try {
                    FirebaseService::sendToUser(
                        $owner,
                        "New Township Lead! 🏡",
                        "{$enquiry->name} ({$enquiry->phone}) enquired about {$colony->name}",
                        ['type' => 'colony_lead', 'colony_id' => (string)$colony->id],
                        route('colony-owner.colonies.leads', ['colony_id' => $colony->id])
                    );
                } catch (\Exception $e) {
                    // Push notification exception handled silently
                }
            }

            // 2. Notify Admin
            try {
                AdminNotification::send(
                    'colony_lead',
                    "New Colony Lead: {$colony->name}",
                    "{$enquiry->name} ({$enquiry->phone}) submitted {$intentLabel} for '{$colony->name}'.",
                    route('admin.colonies.leads', ['colony' => $colony->id]),
                    'fa-map-location-dot'
                );
            } catch (\Exception $e) {
                Log::warning("Colony lead admin notification failed: " . $e->getMessage());
            }
        } catch (\Exception $e) {
            Log::error("NotificationService notifyColonyLeadReceived error: " . $e->getMessage());
        }
    }

    /**
     * Notify Colony Owner when their colony is approved and published live.
     */
    public static function notifyColonyApproved(\App\Models\Colony $colony): void
    {
        try {
            $colony->loadMissing('user');
            $owner = $colony->user;
            if (!$owner || $owner->role !== 'colony_owner') {
                return;
            }

            UserNotification::send(
                $owner->id,
                'colony_approved',
                "Colony Approved: {$colony->name}",
                "Great news! Your colony '{$colony->name}' has been verified by Admin and is now live publicly.",
                route('colony-owner.colonies.show', $colony->id),
                'fa-circle-check'
            );

            try {
                FirebaseService::sendToUser(
                    $owner,
                    "Colony Approved & Live! ✅",
                    "'{$colony->name}' is now visible to buyers.",
                    ['type' => 'colony_approved', 'colony_id' => (string) $colony->id],
                    route('colony-owner.colonies.show', $colony->id)
                );
            } catch (\Throwable $fbEx) {
                // Silent push fallback
            }
        } catch (\Throwable $e) {
            Log::warning("NotificationService notifyColonyApproved error: " . $e->getMessage());
        }
    }

    /**
     * Notify Colony Owner when their colony submission is rejected.
     */
    public static function notifyColonyRejected(\App\Models\Colony $colony): void
    {
        try {
            $colony->loadMissing('user');
            $owner = $colony->user;
            if (!$owner || $owner->role !== 'colony_owner') {
                return;
            }

            $reason = $colony->rejection_reason ?: 'Please review and update your colony details before resubmitting.';
            UserNotification::send(
                $owner->id,
                'colony_rejected',
                "Colony Needs Correction: {$colony->name}",
                "Your colony '{$colony->name}' was rejected by Admin. Reason: {$reason}",
                route('colony-owner.colonies.edit', $colony->id),
                'fa-circle-exclamation'
            );

            try {
                FirebaseService::sendToUser(
                    $owner,
                    "Colony Needs Correction ⚠️",
                    "'{$colony->name}' requires updates before approval.",
                    ['type' => 'colony_rejected', 'colony_id' => (string) $colony->id],
                    route('colony-owner.colonies.edit', $colony->id)
                );
            } catch (\Throwable $fbEx) {
                // Silent push fallback
            }
        } catch (\Throwable $e) {
            Log::warning("NotificationService notifyColonyRejected error: " . $e->getMessage());
        }
    }

    /**
     * Notify Colony Owner when their account is blocked/deactivated or reactivated by Admin.
     */
    public static function notifyColonyOwnerAccountStatus(User $owner, bool $isBlocked, ?string $reason = null): void
    {
        try {
            if ($owner->role !== 'colony_owner') {
                return;
            }

            $title = $isBlocked ? 'Account Deactivated' : 'Account Reactivated';
            $message = $isBlocked
                ? 'Your Colony Owner account has been deactivated by an administrator.' . ($reason ? " Reason: {$reason}" : '')
                : 'Your Colony Owner account has been reactivated. You can now access your colony workspace.';

            UserNotification::send(
                $owner->id,
                $isBlocked ? 'account_blocked' : 'account_reactivated',
                $title,
                $message,
                route('colony-owner.dashboard'),
                $isBlocked ? 'fa-ban' : 'fa-circle-check'
            );
        } catch (\Throwable $e) {
            Log::warning("NotificationService notifyColonyOwnerAccountStatus error: " . $e->getMessage());
        }
    }

    /**
     * Notify Owner/Broker and Admin when a buyer/tenant submits an enquiry, site visit, or loan request.
     */
    public static function notifyPropertyEnquiryReceived(?User $sender, Room $room, Enquiry $enquiry): void
    {
        try {
            $room->loadMissing(['owner', 'broker']);
            $host = $room->listing_type === 'broker' ? ($room->broker ?: $room->owner) : ($room->owner ?: $room->broker);
            $typeLabel = $enquiry->typeLabel();
            $senderName = $sender?->name ?: $enquiry->guest_name ?: 'A visitor';

            if ($host) {
                try {
                    UserNotification::send(
                        $host->id,
                        'new_enquiry',
                        "New {$typeLabel}: {$room->title}",
                        "{$senderName} submitted a {$typeLabel} for '{$room->title}'. Check your leads dashboard.",
                        $host->role === 'broker' ? route('agent.enquiries') : route('owner.enquiries'),
                        'fa-paper-plane'
                    );
                } catch (\Exception $e) {
                    Log::warning("Enquiry host notification failed: " . $e->getMessage());
                }

                try {
                    FirebaseService::sendToUser(
                        $host,
                        "New Property Lead! 🏠",
                        "{$senderName} submitted {$typeLabel} for '{$room->title}'",
                        ['type' => 'property_enquiry', 'room_id' => (string) $room->id],
                        $host->role === 'broker' ? route('agent.enquiries') : route('owner.enquiries')
                    );
                } catch (\Exception $e) {
                    // Push notification handled silently
                }
            }

            // Notify Admin
            try {
                AdminNotification::send(
                    'property_enquiry',
                    "New Property Enquiry: {$room->title}",
                    "{$senderName} submitted {$typeLabel} for '{$room->title}'.",
                    route('admin.enquiries'),
                    'fa-inbox'
                );
            } catch (\Exception $e) {
                Log::warning("Enquiry admin notification failed: " . $e->getMessage());
            }
        } catch (\Exception $e) {
            Log::error("NotificationService notifyPropertyEnquiryReceived error: " . $e->getMessage());
        }
    }
}


