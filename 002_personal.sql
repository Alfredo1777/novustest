/***************************************************************************************
         Autor:  [Tu Nombre]
   Instrucción:  ALTER TABLE personal
      Tabla(s): `personal`
      Objetivo:  Modifica el campo `curp` para permitir valores nulos (NULL).
                 
                 Se mantiene el tipo de dato como VARCHAR(18) (longitud estándar 
                 de una CURP en México), pero se retira la restricción NOT NULL 
                 para permitir que se inserten o actualicen registros en los 
                 cuales aún no se cuenta con este identificador.
         Fecha:  17/06/2026
       Versión:  1.0
****************************************************************************************/
ALTER TABLE `personal`
MODIFY `curp` VARCHAR(18) NULL;
