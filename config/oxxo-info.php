<?php
/**
 * Configuración para pagos OXXO
 */

class OxxoInfo {
    
    /**
     * Obtener información de la cuenta OXXO principal
     */
    public static function getPrimaryOxxo() {
        return [
            'company_name' => 'Mi Tienda Online S.A. de C.V.',
            'company_rfc' => 'MTO123456789',
            'account_number' => '01234567890123456789',
            'reference_id' => 'OXXO-REFERENCE-ID', // Se genera automáticamente
            'amount' => 0, // Se completará con el total del pedido
            'phone_number' => '(55) 1234-5678',
            'instructions' => [
                'Acerca a tu tienda OXXO más cercana',
                'Solicita realizar un pago',
                'Proporciona el número de referencia: [REFERENCE]',
                'Entrega la cantidad exacta: [AMOUNT]',
                'Conserva tu ticket/comprobante',
                'Tu pedido será procesado en 24-48 horas'
            ]
        ];
    }
    
    /**
     * Generar número de referencia único para OXXO
     */
    public static function generateReference($orderId) {
        return 'OXXO-' . date('Y') . '-' . str_pad($orderId, 6, '0', STR_PAD_LEFT);
    }
    
    /**
     * Obtener todas las instrucciones de pago OXXO
     */
    public static function getPaymentInstructions($reference, $amount) {
        $primaryOxxo = self::getPrimaryOxxo();
        
        $instructions = $primaryOxxo['instructions']; 
        
        // Reemplazar placeholders
        foreach ($instructions as &$instruction) {
            $instruction = str_replace('[REFERENCE]', $reference, $instruction);
            $instruction = str_replace('[AMOUNT]', '$' . number_format($amount, 2), $instruction);
        } 
        
        return $instructions;
    }
}
?>





