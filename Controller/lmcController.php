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
     * @param float $weight
     * @param float $height
     * @return array{BMIrange: string, imc: null|null}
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
     * Validação de zero
     * @param float $weight
     * @param float $height
     * @return array{BMIrange: string, imc: null|null}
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
     * Validação de dados para cálculo do IMC 
     * @param float $weight Peso
     * @param float $height Altura
     * @return array{BMIrange: string, imc: null|null} Resultado da validação
     */
    public function validateData(float $weight, float $height): array|null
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
     * Validação, Cálculo e classificação do IMC
     * @param float $weight Peso
     * @param float $height Altura
     * @return array{BMIrange: string, imc: float} IMC calculado e  classificação
     */
    public function calcularImc(float $weight, float $height)
    {
        $this->validateData($weight, $height);

        $imc = round($weight / ($height), 2);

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
            $imc >= 18.5 and $imc < 25 => "Peso Normal",
            $imc >= 25 and $imc < 30 => "Sobrepeso",
            $imc >= 30 and $imc < 35 => "Obesidade grau I",
            $imc >= 35 and $imc < 40 => "Obesidade grau II",
            default => "Obesidade grau III"
        };
    }

    /**
     * Salvar IMC no banco de dados 
     * @param float $weight
     * @param float $height
     * @param float $result
     * @param int $id_user
     * @return bool
     */
    public function saveImC(float $weight, float $height, float $result, int $id_user)
    {
        return $this->imcModel->createImC($weight, $height, $result, $id_user);
    }

    /**
     * Excluir IMC
     * @param int $id identifica um registro de IMC
     * @return bool retorno da exclusão (true/false)
     * 
     */
    public function deleteIMC(int $id): bool
    {
        return $this->imcModel->deleteImC($id);
    }

    /**
     * Busca o histórico de IMCs cadastrados pelo usuário
     * @param int $id_user 
     * @return array{imcHistory: array, message: string|array{imcHistory: array|bool, previousImc: mixed, recentImc: mixed, variation:float}} Resultado do IMC mais recente IMC anterior ao recente e variação
     */

    public function getImcHistory(int $id_user)
    {
        $imcHistory = $this->imcModel->getImcHistory($id_user);

        if (\count($imcHistory) < 2) {
            return [
                "menssage" => "Não há IMC's o suficiente para calcular a variação.",
                "imcHistory" => []
            ];
        }

        $recentImcKey = array_key_last($imcHistory);
       
        $previousImcKey = $imcHistory - 1;

        $recentImc = $imcHistory[$recentImcKey];
        $previousImc = $imcHistory[$previousImcKey];

        /*Ele irá fazer: 33.5 - 22.5 (esses números vem do resultado do
            cálculo do IMC)
            $variaton = 11;
        */
        $variation = round($recentImc["result"] - $previousImc["result"], 2);

        return [
            "recentImc" => $recentImc["result"], //resultado do imc mais recente
            "previousImc" => $previousImc["result"], //resultado do imc anterior
            "variation"=> $variation, //variação entre os dois resultados
            "imcHistory"=> $imcHistory 
           
        ];
    }

}