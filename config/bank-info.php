<?php
/**
 * Configuración de datos bancarios para transferencias/depósitos
 */

class BankInfo {
    
    // Datos bancarios principales
    public static function getPrimaryBank() {
        return [
            'bank_name' => 'Banco Santander',
            'account_holder' => 'MI TIENDA ONLINE S.A. DE C.V.',
            'account_number' => '0141-8006-3456-7890',
            'clabe' => '014180663456789012',
            'currency' => 'MXN',
            'branch_name' => 'Sucursal 8006',
            'branch_address' => 'Av. Insurgentes Sur 1642, Col. Guadalupe Inn, Ciudad de México, CP 01020'
        ];
    }
    
    // Datos bancarios alternativos (si tienes múltiples cuentas)
    public static function getAlternativeBank() {
        return [
            'bank_name' => 'BBVA Bancomer',
            'account_holder' => 'MI TIENDA ONLINE S.A. DE C.V.',
            'account_number' => '0123-4567-8901-2345',
            'clabe' => '012345678901234567',
            'currency' => 'MXN',
            'branch_name' => 'Sucursal 4567',
            'branch_address' => 'Av. Reforma 412, Col. Juárez, Ciudad de México, CP 06600'
        ];
    }
    
    // Obtener información bancaria para selección
    public static function getAllBanks() {
        return [
            self::getPrimaryBank(),
            self::getAlternativeBank()
        ];
    }
    
    // Validar datos bancarios antes de enviar
    public static function validateBankData($bankData) {
        return !empty($bankData['account_number']) && 
               !empty($bankData['clabe']) && 
               !empty($bankData['account_holder']);
    }
}
?>
