<?php

declare(strict_types=1);

namespace KGV24\Library;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;

final class Renderer
{
    public static function render(string $type, array $items, int $limit = 0, string $inquiryEmail = ''): string
    {
        Language::load();

        if ($limit > 0) {
            $items = array_slice($items, 0, $limit);
        }

        if ($items === []) {
            return self::notice(self::emptyMessage($type), 'empty');
        }

        return match ($type) {
            'vacant-plots' => self::renderPlots($items, $inquiryEmail),
            'work-assignments' => self::renderWorkAssignments($items),
            'meetings' => self::renderMeetings($items),
            default => self::notice(self::text('LIB_KGV24_UNKNOWN_TYPE'), 'error'),
        };
    }

    public static function notice(string $message, string $type = 'error'): string
    {
        return '<div class="kgv24-notice kgv24-notice--' . self::escape($type) . '">' . self::escape($message) . '</div>';
    }

    private static function renderPlots(array $plots, string $inquiryEmail): string
    {
        $html = '<div class="kgv24-grid" data-kgv24-component="vacant-gardens">';

        foreach ($plots as $plot) {
            $number = self::value($plot, ['number', 'plot_number', 'nr', 'name', 'title']);
            $location = self::value($plot, ['path_name', 'path', 'street', 'location']);
            $area = self::value($plot, ['area_sqm', 'area', 'size_sqm', 'size']);
            $title = $number !== '' ? Text::sprintf('LIB_KGV24_GARDEN', $number) : self::text('LIB_KGV24_FREE_PLOT');
            $html .= '<article class="kgv24-card"><div class="kgv24-card__header">';
            $html .= '<span class="kgv24-card__badge">' . self::escape(self::text('LIB_KGV24_FREE')) . '</span><h3>' . self::escape($title) . '</h3></div>';

            if ($location !== '' || $area !== '') {
                $html .= '<dl class="kgv24-card__facts">';
                $html .= $location !== '' ? '<div><dt>' . self::escape(self::text('LIB_KGV24_LOCATION')) . '</dt><dd>' . self::escape($location) . '</dd></div>' : '';
                $html .= $area !== '' ? '<div><dt>' . self::escape(self::text('LIB_KGV24_SIZE')) . '</dt><dd>' . self::escape(self::formatArea($area)) . '</dd></div>' : '';
                $html .= '</dl>';
            }

            $html .= self::plotInquiryLink($inquiryEmail, $title);

            $html .= '</article>';
        }

        return $html . '</div>';
    }

    private static function plotInquiryLink(string $email, string $plotTitle): string
    {
        $email = trim($email);

        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return '';
        }

        $subject = Text::sprintf('LIB_KGV24_PLOT_INQUIRY_SUBJECT', $plotTitle);
        $body = Text::sprintf('LIB_KGV24_PLOT_INQUIRY_BODY', $plotTitle);
        $href = 'mailto:' . $email . '?subject=' . rawurlencode($subject) . '&body=' . rawurlencode($body);

        return '<a class="kgv24-card__action" href="' . self::escape($href) . '">' . self::escape(self::text('LIB_KGV24_PLOT_INQUIRY')) . '</a>';
    }

    private static function renderWorkAssignments(array $items): string
    {
        $html = '<div class="kgv24-list" data-kgv24-component="work-assignments">';

        foreach ($items as $item) {
            $date = self::formatDate(self::value($item, ['starts_at', 'date', 'scheduled_at']));
            $title = self::value($item, ['title', 'name']) ?: self::text('LIB_KGV24_WORK_ASSIGNMENT');
            $description = self::value($item, ['description', 'task', 'what']);
            $slots = self::value($item, ['available_slots', 'free_slots', 'places_available']);
            $html .= '<article class="kgv24-card">';
            $html .= $date !== '' ? '<div class="kgv24-card__date">' . self::escape($date) . '</div>' : '';
            $html .= '<h3>' . self::escape($title) . '</h3>';
            $html .= $description !== '' ? '<p>' . nl2br(self::escape($description)) . '</p>' : '';
            $html .= '<dl class="kgv24-card__facts"><div><dt>' . self::escape(self::text('LIB_KGV24_FREE_SLOTS')) . '</dt><dd>' . self::escape(self::formatSlots($slots)) . '</dd></div></dl>';
            $html .= '</article>';
        }

        return $html . '</div>';
    }

    private static function renderMeetings(array $items): string
    {
        $html = '<div class="kgv24-list" data-kgv24-component="meetings">';

        foreach ($items as $item) {
            $date = self::formatDate(self::value($item, ['scheduled_at', 'date']));
            $title = self::value($item, ['title', 'name']) ?: self::text('LIB_KGV24_MEETING');
            $location = self::value($item, ['location', 'place', 'venue']);
            $html .= '<article class="kgv24-card">';
            $html .= $date !== '' ? '<div class="kgv24-card__date">' . self::escape($date) . '</div>' : '';
            $html .= '<h3>' . self::escape($title) . '</h3>';
            $html .= $location !== '' ? '<dl class="kgv24-card__facts"><div><dt>' . self::escape(self::text('LIB_KGV24_PLACE')) . '</dt><dd>' . self::escape($location) . '</dd></div></dl>' : '';

            if (isset($item['agenda']) && is_array($item['agenda'])) {
                $agenda = array_filter($item['agenda'], static fn ($value): bool => is_scalar($value) && trim((string) $value) !== '');
                if ($agenda !== []) {
                    $html .= '<div class="kgv24-card__section"><strong>' . self::escape(self::text('LIB_KGV24_AGENDA')) . '</strong><ul>';
                    foreach ($agenda as $agendaItem) {
                        $html .= '<li>' . self::escape((string) $agendaItem) . '</li>';
                    }
                    $html .= '</ul></div>';
                }
            }

            $html .= '</article>';
        }

        return $html . '</div>';
    }

    private static function value(array $item, array $keys): string
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $item) && is_scalar($item[$key]) && trim((string) $item[$key]) !== '') {
                return trim((string) $item[$key]);
            }
        }

        return '';
    }

    private static function formatArea(string $area): string
    {
        return is_numeric($area) ? number_format((float) $area, 0, ',', '.') . ' m²' : $area;
    }

    private static function formatSlots(string $slots): string
    {
        if ($slots === '') {
            return self::text('LIB_KGV24_NO_INFORMATION');
        }

        $number = number_format((int) $slots, 0, ',', '.');

        return Text::sprintf((int) $slots === 1 ? 'LIB_KGV24_SLOT' : 'LIB_KGV24_SLOTS', $number);
    }

    private static function formatDate(string $value): string
    {
        if ($value === '') {
            return '';
        }

        try {
            return Factory::getDate($value)->format(self::text('LIB_KGV24_DATE_FORMAT'));
        } catch (\Throwable) {
            return $value;
        }
    }

    private static function emptyMessage(string $type): string
    {
        return match ($type) {
            'vacant-plots' => self::text('LIB_KGV24_EMPTY_PLOTS'),
            'work-assignments' => self::text('LIB_KGV24_EMPTY_WORK_ASSIGNMENTS'),
            'meetings' => self::text('LIB_KGV24_EMPTY_MEETINGS'),
            default => self::text('LIB_KGV24_EMPTY_GENERIC'),
        };
    }

    private static function text(string $key): string
    {
        Language::load();

        return Text::_($key);
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
