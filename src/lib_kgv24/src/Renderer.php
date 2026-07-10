<?php

declare(strict_types=1);

namespace KGV24\Library;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;

final class Renderer
{
    public static function render(string $type, array $items, int $limit = 0): string
    {
        if ($limit > 0) {
            $items = array_slice($items, 0, $limit);
        }

        if ($items === []) {
            return self::notice(self::emptyMessage($type), 'empty');
        }

        return match ($type) {
            'vacant-plots' => self::renderPlots($items),
            'work-assignments' => self::renderWorkAssignments($items),
            'meetings' => self::renderMeetings($items),
            default => self::notice('Unbekannter KGV24-Datentyp.', 'error'),
        };
    }

    public static function notice(string $message, string $type = 'error'): string
    {
        return '<div class="kgv24-notice kgv24-notice--' . self::escape($type) . '">' . self::escape($message) . '</div>';
    }

    private static function renderPlots(array $plots): string
    {
        $html = '<div class="kgv24-grid" data-kgv24-component="vacant-gardens">';

        foreach ($plots as $plot) {
            $number = self::value($plot, ['number', 'plot_number', 'nr', 'name', 'title']);
            $location = self::value($plot, ['path_name', 'path', 'street', 'location']);
            $area = self::value($plot, ['area_sqm', 'area', 'size_sqm', 'size']);
            $title = $number !== '' ? 'Garten ' . $number : 'Freier Garten';
            $html .= '<article class="kgv24-card"><div class="kgv24-card__header">';
            $html .= '<span class="kgv24-card__badge">Frei</span><h3>' . self::escape($title) . '</h3></div>';

            if ($location !== '' || $area !== '') {
                $html .= '<dl class="kgv24-card__facts">';
                $html .= $location !== '' ? '<div><dt>Lage</dt><dd>' . self::escape($location) . '</dd></div>' : '';
                $html .= $area !== '' ? '<div><dt>Größe</dt><dd>' . self::escape(self::formatArea($area)) . '</dd></div>' : '';
                $html .= '</dl>';
            }

            $html .= '</article>';
        }

        return $html . '</div>';
    }

    private static function renderWorkAssignments(array $items): string
    {
        $html = '<div class="kgv24-list" data-kgv24-component="work-assignments">';

        foreach ($items as $item) {
            $date = self::formatDate(self::value($item, ['starts_at', 'date', 'scheduled_at']));
            $title = self::value($item, ['title', 'name']) ?: 'Arbeitseinsatz';
            $description = self::value($item, ['description', 'task', 'what']);
            $slots = self::value($item, ['available_slots', 'free_slots', 'places_available']);
            $html .= '<article class="kgv24-card">';
            $html .= $date !== '' ? '<div class="kgv24-card__date">' . self::escape($date) . '</div>' : '';
            $html .= '<h3>' . self::escape($title) . '</h3>';
            $html .= $description !== '' ? '<p>' . nl2br(self::escape($description)) . '</p>' : '';
            $html .= '<dl class="kgv24-card__facts"><div><dt>Freie Plätze</dt><dd>' . self::escape(self::formatSlots($slots)) . '</dd></div></dl>';
            $html .= '</article>';
        }

        return $html . '</div>';
    }

    private static function renderMeetings(array $items): string
    {
        $html = '<div class="kgv24-list" data-kgv24-component="meetings">';

        foreach ($items as $item) {
            $date = self::formatDate(self::value($item, ['scheduled_at', 'date']));
            $title = self::value($item, ['title', 'name']) ?: 'Versammlung';
            $location = self::value($item, ['location', 'place', 'venue']);
            $html .= '<article class="kgv24-card">';
            $html .= $date !== '' ? '<div class="kgv24-card__date">' . self::escape($date) . '</div>' : '';
            $html .= '<h3>' . self::escape($title) . '</h3>';
            $html .= $location !== '' ? '<dl class="kgv24-card__facts"><div><dt>Ort</dt><dd>' . self::escape($location) . '</dd></div></dl>' : '';

            if (isset($item['agenda']) && is_array($item['agenda'])) {
                $agenda = array_filter($item['agenda'], static fn ($value): bool => is_scalar($value) && trim((string) $value) !== '');
                if ($agenda !== []) {
                    $html .= '<div class="kgv24-card__section"><strong>Agenda</strong><ul>';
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
            return 'Keine Angabe';
        }

        return (int) $slots === 1 ? '1 Platz' : (int) $slots . ' Plätze';
    }

    private static function formatDate(string $value): string
    {
        if ($value === '') {
            return '';
        }

        try {
            return Factory::getDate($value)->format('d.m.Y H:i');
        } catch (\Throwable) {
            return $value;
        }
    }

    private static function emptyMessage(string $type): string
    {
        return match ($type) {
            'vacant-plots' => 'Aktuell sind keine freien Gärten verfügbar.',
            'work-assignments' => 'Aktuell sind keine kommenden Arbeitseinsätze geplant.',
            'meetings' => 'Aktuell sind keine kommenden Versammlungen geplant.',
            default => 'Aktuell sind keine Einträge verfügbar.',
        };
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
