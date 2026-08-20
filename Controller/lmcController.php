<?php

namespace Controller;

use Model\Imc;

class ImcController
{
    private $imcModel;

    public function __construct()
    {
        $this->imcModel = new Imc();
    }
    /**
     * Validação de números negativos
     * @param float $weight Peso
     * @param float $height Altura
     * @return array{BMIrange: string, imc: null|null} Retorno final caso número seja negativo
     */
    private function verifyNegativeNumbers(float $weight, float $height): array|null
    {
        if ($weight < 0 or $height < 0) {
            return [
                "imc" => null,
                "BMIrange" => "O peso e a altura devem conter valores positivos."
            ];
        }

        return null;
    }
    /**
     * Validação de números zero
     * @param float $weight Peso
     * @param float $height Altura
     * @return array{BMIrange: string, imc: null|null} Retorno final caso número seja zero
     */
    private function verifyZeroNumbers(float $weight, float $height): array|null
    {
        if ($weight == 0 or $height == 0) {
            return [
                "imc" => null,
                "BMIrange" => "O peso e a altura devem ser maiores que zero."
            ];
        }

        return null;
    }
    /**
     * Validação de dados para calculo de IMC
     * @param float $weight Peso
     * @param float $height Altura
     * @return array{BMIrange: string, imc: null|null} Resultado da validação
     */
    public function validateData(float $weight, float $height)
    {
        $negativeNumbers = $this->verifyNegativeNumbers($weight, $height);
        if ($negativeNumbers !== null) {
            return $negativeNumbers;
        }

        $zeroNumbers = $this->verifyZeroNumbers($weight, $height);
        if ($zeroNumbers !== null) {
            return $zeroNumbers;
        }

        return null;
    }
    /**
     * Validação, Calculo e classificação de IMC
     * @param float $weight Peso
     * @param float $height Altura
     * @return array{BMIrange: string, imc: float} IMC calculado e classificação
     */
    public function calculateImc(float $weight, float $height): array|null
    {
        $this->validateData($weight, $height);

        $imc = round($weight / ($height * $height), 2);

        return [
            "imc" => $imc,
            "BMIrange" => $this->classifyIMC($imc)
        ];
    }


    /**
     * Classificar IMC
     * @param float $imc Resultado da operação de cálculo de IMC
     * @return string Classificação do IMC
     */
    public function classifyIMC(float $imc): string
    {
        return match (true) {
            $imc < 18.5 => "Abaixo do peso",
            $imc >= 18.5 and $imc < 25 => "Peso normal",
            $imc >= 25 and $imc < 30 => "Sobrepeso",
            $imc >= 30 and $imc < 35 => "Obesidade grau I",
            $imc >= 35 and $imc < 40 => "Obesidade grau II",
            default => "Obesidade Grau III"
        };
    }
    /**
     * Salva IMC no banco de dados
     * @param float $weight peso
     * @param float $height altura
     * @param float $result resultado do cálculo de IMC
     * @param int $id_user identificador do usuário
     * @return bool cadastro bem sucedido
     */
    public function saveIMC(float $weight, float $height, float $result, int $id_user): bool
    {
        return $this->imcModel->createImc($weight, $height, $result, $id_user);
    }
    /**
     * Excluir IMC
     * @param int $id identifica um registro de IMC
     * @return bool retorno da exclusão (true/false)
     */
    public function deleteIMC(int $id): bool
    {
        return $this->imcModel->deleteImc($id);
    }
    /**
     * Busca o histórico de IMCs cadastrados pelo usúario
     * @param int $id_user Identificador do usúario
     * @return array{imcHistory:array, menssage: string |array {imcHistory: array |bool, previous: mixed, recenteImc: mixed, variation: float}} Resultado do IMC mais recente, IMC anterior ao recente e variação.
     */

    public function getImcHistory(int $id_user): array
    {
        $imcHistory = $this->imcModel->getImcHistory($id_user);

        if (\count($imcHistory) < 2) {
            return [
                "menssage" => "Não há IMCs o suficiente para calcular a variação",
                "imcHistory" => []
            ];
        }
    }

    private function getImcEvolution($imcHistory)
    {
        $recentImcKey = array_key_last($imcHistory);

        $previousImc = $imcHistory = 1;

        $recentImc = $imcHistory[$recentImcKey];
        $previousImc = $imcHistory[$previousImcKey];

        /**
         * Ele irá fazer 33.5 - 22.5 (eses números vem do resultado do 
         * cálculo do IMC)
         * $variation = 11 ;
         */

        $variation = round($recentImc["result"] - $previousImc["result"], 2);

        return [
            "recenteImc" => $recentImc["result"],
            "previousImc" => $previousImc["result"],
            "variation" => $variation,
            "imcHistory" => $imcHistory
        ];

    }
}