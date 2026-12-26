<?php

namespace MathCelebrity;

/** Calls the API with an API key, or with an OAuth access token. */
class MathCelebrityAPI
{
    private $apiKey;
    private $baseURL;
    private $timeout;

    public function __construct($apiKey, $baseURL = 'https://api.mathcelebrity.com', $timeout = 30)
    {
        $this->apiKey = $apiKey;
        $this->baseURL = rtrim($baseURL, '/');
        $this->timeout = (int) $timeout;
    }

    private function request($endpoint, array $data = [])
    {
        return Http::post($this->baseURL . '/' . $endpoint, json_encode($data ?: new \stdClass()), ['Authorization: Bearer ' . $this->apiKey, 'Content-Type: application/json'], $this->timeout);
    }

    /** math:solve */
    public function solve($problem) { return $this->request('solve', ['problem' => $problem]); }
    /** math:solve. One practice problem. All filters are optional: topic, grade, difficulty, standard. */
    public function random(array $filters = []) { return $this->request('random', $filters); }
    /** math:solve. Plain-text answer and steps. */
    public function solution($problem) { return $this->request('v1/solutions', ['problem' => $problem]); }
    /** quiz:generate. One random quiz question. */
    public function quiz($options = []) { return $this->request('randomquiz', $options); }
    /** quiz:generate. 1 to 20 questions of one calculator. */
    public function quizQuestions($calculatorId, $count = 5) { return $this->request('v1/quizzes', ['calculator_id' => (int) $calculatorId, 'count' => (int) $count]); }
    /** puzzle:generate */
    public function sudoku() { return $this->request('sudoku'); }
    public function anagram() { return $this->request('anagram'); }
    /** math:read */
    public function define($word) { return $this->request('define', ['word' => $word]); }
    public function subjects() { return $this->request('subjects'); }
    public function calculators() { return $this->request('calculators'); }
    /** catalog:read */
    public function products() { return $this->request('products'); }
}
