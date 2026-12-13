<?php

namespace App\Support;

/**
 * Label + kelas Bootstrap untuk status/prioritas/metode yang tampil di banyak halaman.
 * Dipusatkan di sini supaya view tidak mengulang array yang sama.
 */
class Badge
{
    private const DANGER = 'bg-danger-subtle text-danger-emphasis';
    private const WARNING = 'bg-warning-subtle text-warning-emphasis';
    private const SUCCESS = 'badge-available';
    private const MUTED = 'bg-secondary-subtle text-secondary-emphasis';
    private const INFO = 'bg-info-subtle text-info-emphasis';

    /** @return array{0:string,1:string} [kelas, label] */
    public static function bill(string $status): array
    {
        return [
            'UNPAID' => [self::DANGER, __('Belum Dibayar')],
            'OVERDUE' => [self::DANGER, __('Terlambat')],
            'PENDING_VERIFICATION' => [self::WARNING, __('Menunggu')],
            'PAID' => [self::SUCCESS, __('Lunas')],
        ][$status] ?? [self::MUTED, $status];
    }

    public static function payment(string $status): array
    {
        return [
            'PENDING' => [self::WARNING, __('Menunggu')],
            'APPROVED' => [self::SUCCESS, __('Disetujui')],
            'REJECTED' => [self::DANGER, __('Ditolak')],
        ][$status] ?? [self::MUTED, $status];
    }

    public static function room(string $status): array
    {
        return [
            'AVAILABLE' => [self::SUCCESS, __('Tersedia')],
            'OCCUPIED' => [self::MUTED, __('Terisi penuh')],
            'MAINTENANCE' => [self::WARNING, 'Maintenance'],
        ][$status] ?? [self::MUTED, $status];
    }

    public static function complaint(string $status): array
    {
        return [
            'OPEN' => [self::DANGER, 'Open'],
            'IN_PROGRESS' => [self::WARNING, 'In Progress'],
            'RESOLVED' => [self::SUCCESS, 'Resolved'],
            'CLOSED' => [self::MUTED, 'Closed'],
        ][$status] ?? [self::MUTED, $status];
    }

    public static function priority(string $priority): array
    {
        return [
            'LOW' => [self::MUTED, __('Rendah')],
            'MEDIUM' => [self::WARNING, __('Sedang')],
            'HIGH' => [self::DANGER, __('Tinggi')],
        ][$priority] ?? [self::MUTED, $priority];
    }

    public static function method(?string $method): string
    {
        return [
            'BANK_TRANSFER' => 'Transfer Bank',
            'E_WALLET' => 'E-Wallet',
            'CASH' => __('Tunai'),
        ][$method] ?? (string) $method;
    }

    public static function roomType(?string $type): string
    {
        return [
            'STANDARD' => 'Standard',
            'DELUXE' => 'Deluxe',
            'VIP' => 'VIP',
        ][$type] ?? ucfirst(strtolower((string) $type));
    }

    public static function category(?string $category): string
    {
        return [
            'ELECTRICITY' => __('Listrik'),
            'WATER' => __('Air / Sanitasi'),
            'FACILITY' => __('Fasilitas Kamar'),
            'CLEANLINESS' => __('Kebersihan'),
            'SECURITY' => __('Keamanan'),
            'OTHER' => __('Lainnya'),
        ][$category] ?? (string) $category;
    }

    /** Kelompok entitas pada Activity Log: [label, kelas badge]. */
    public static function logEntity(string $entity): array
    {
        return [
            'Payment' => [__('Pembayaran'), self::SUCCESS],
            'Bill' => [__('Tagihan'), self::INFO],
            'Room' => [__('Kamar'), self::MUTED],
            'Complaint' => [__('Komplain'), self::DANGER],
            'Rental' => [__('Sewa'), self::SUCCESS],
            'Tenant' => [__('Penghuni'), self::MUTED],
        ][$entity] ?? [$entity, self::MUTED];
    }

    public static function logAction(string $action): string
    {
        return [
            'BILL_GENERATED' => __('Menerbitkan tagihan'),
            'COMPLAINT_STATUS_CHANGED' => __('Memperbarui status komplain'),
            'COMPLAINT_SUBMITTED' => __('Mengajukan komplain baru'),
            'PAYMENT_APPROVED' => __('Menyetujui pembayaran'),
            'PAYMENT_REJECTED' => __('Menolak pembayaran'),
            'PAYMENT_SUBMITTED' => __('Mengunggah bukti pembayaran'),
            'RENTAL_CHECKOUT' => __('Check-out penghuni'),
            'RENTAL_CREATED' => __('Check-in penghuni'),
            'ROOM_CREATED' => __('Menambah kamar'),
            'ROOM_STATUS_CHANGED' => __('Mengubah status kamar'),
            'ROOM_UPDATED' => __('Memperbarui data kamar'),
            'TENANT_CREATED' => __('Mendaftarkan penghuni'),
            'TENANT_UPDATED' => __('Memperbarui data penghuni'),
        ][$action] ?? $action;
    }
}
