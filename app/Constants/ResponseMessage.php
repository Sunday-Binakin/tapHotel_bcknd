<?php

namespace App\Constants;

class ResponseMessage
{
    // Authentication Messages
    public const AUTH_REGISTER_SUCCESS = 'Account created successfully. Please verify your email.';
    public const AUTH_LOGIN_SUCCESS = 'Logged in successfully.';
    public const AUTH_LOGOUT_SUCCESS = 'Logged out successfully.';
    public const AUTH_PASSWORD_RESET_LINK_SENT = 'Password reset link sent to your email.';
    public const AUTH_PASSWORD_RESET_SUCCESS = 'Password reset successfully.';
    public const AUTH_PASSWORD_CHANGED = 'Password changed successfully.';
    public const AUTH_EMAIL_VERIFIED = 'Email verified successfully.';
    public const AUTH_VERIFICATION_EMAIL_SENT = 'Verification email sent successfully.';
    public const AUTH_TOKEN_REFRESHED = 'Access token refreshed successfully.';

    // User Profile Messages
    public const USER_PROFILE_RETRIEVED = 'Profile retrieved successfully.';
    public const USER_PROFILE_UPDATED = 'Profile updated successfully.';
    public const USER_RETRIEVED = 'User details retrieved successfully.';
    public const USERS_RETRIEVED = 'Users retrieved successfully.';

    // User Management Messages (Admin)
    public const USER_ACTIVATED = 'User account activated successfully.';
    public const USER_DEACTIVATED = 'User account deactivated successfully.';
    public const USER_ROLE_UPDATED = 'User role updated successfully.';
    public const USER_DELETED = 'User deleted successfully.';

    // Booking Messages (for future use)
    public const BOOKING_CREATED = 'Booking created successfully.';
    public const BOOKING_UPDATED = 'Booking updated successfully.';
    public const BOOKING_CANCELLED = 'Booking cancelled successfully.';
    public const BOOKING_RETRIEVED = 'Booking details retrieved successfully.';
    public const BOOKINGS_RETRIEVED = 'Bookings retrieved successfully.';

    // Room Messages (for future use)
    public const ROOM_CREATED = 'Room created successfully.';
    public const ROOM_UPDATED = 'Room details updated successfully.';
    public const ROOM_DELETED = 'Room deleted successfully.';
    public const ROOM_RETRIEVED = 'Room details retrieved successfully.';
    public const ROOMS_RETRIEVED = 'Rooms retrieved successfully.';
    public const ROOM_AVAILABILITY_CHECKED = 'Room availability checked successfully.';

    // Payment Messages (for future use)
    public const PAYMENT_PROCESSED = 'Payment processed successfully.';
    public const PAYMENT_REFUNDED = 'Payment refunded successfully.';
    public const PAYMENT_RETRIEVED = 'Payment details retrieved successfully.';
    public const PAYMENTS_RETRIEVED = 'Payment history retrieved successfully.';

    // Testimonial Messages (for future use)
    public const TESTIMONIAL_CREATED = 'Testimonial submitted successfully.';
    public const TESTIMONIAL_UPDATED = 'Testimonial updated successfully.';
    public const TESTIMONIAL_DELETED = 'Testimonial deleted successfully.';
    public const TESTIMONIAL_RETRIEVED = 'Testimonial retrieved successfully.';
    public const TESTIMONIALS_RETRIEVED = 'Testimonials retrieved successfully.';
    public const TESTIMONIAL_APPROVED = 'Testimonial approved successfully.';
    public const TESTIMONIAL_REJECTED = 'Testimonial rejected successfully.';

    // Gallery Messages (for future use)
    public const GALLERY_IMAGE_UPLOADED = 'Image uploaded successfully.';
    public const GALLERY_IMAGE_DELETED = 'Image deleted successfully.';
    public const GALLERY_IMAGES_RETRIEVED = 'Gallery images retrieved successfully.';

    // Service Messages (for future use)
    public const SERVICE_CREATED = 'Service added successfully.';
    public const SERVICE_UPDATED = 'Service updated successfully.';
    public const SERVICE_DELETED = 'Service deleted successfully.';
    public const SERVICE_RETRIEVED = 'Service details retrieved successfully.';
    public const SERVICES_RETRIEVED = 'Services retrieved successfully.';

    // Contact/Inquiry Messages (for future use)
    public const INQUIRY_SUBMITTED = 'Your inquiry has been submitted successfully.';
    public const INQUIRY_REPLIED = 'Reply sent successfully.';
    public const INQUIRIES_RETRIEVED = 'Inquiries retrieved successfully.';

    // General Messages
    public const DATA_RETRIEVED = 'Data retrieved successfully.';
    public const DATA_UPDATED = 'Data updated successfully.';
    public const DATA_DELETED = 'Data deleted successfully.';
    public const REQUEST_PROCESSED = 'Request processed successfully.';
}
