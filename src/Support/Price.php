<?php

namespace SCRoomBookings\Support;

/**
 * One place that decides how a room price is written, so the plugin's
 * own pages and a theme's templates can't drift apart ("£5.5" in one
 * spot, "£5.50" in another).
 */
final class Price
{
    /**
     * Amount as a plain two-decimal string, no currency symbol —
     * "5.50", "14.00", "1,200.00". Empty for anything non-numeric.
     *
     * @param string|float|int $amount
     */
    public static function format($amount): string
    {
        if (! \is_numeric($amount)) {
            return '';
        }

        return \number_format((float) $amount, 2);
    }
}
