<?php

declare(strict_types=1);

namespace Laymont\Cedex\Actions;

use Laymont\Cedex\DTOs\RepairEstimateDTO;
use Laymont\Cedex\Domain\Services\RepairValidator;
use Laymont\Cedex\Domain\Exceptions\CedexValidationException;

/**
 * Action for validating repair estimates.
 * Executes multi-step validation process for repair data.
 */
final class ValidateRepairEstimate
{
    private RepairValidator $validator;

    public function __construct(?RepairValidator $validator = null)
    {
        $this->validator = $validator ?? new RepairValidator();
    }

    /**
     * Execute the validation action.
     *
     * @param RepairEstimateDTO $estimate
     * @return array{valid: bool, errors: array<string>}
     * @throws CedexValidationException
     */
    public function execute(RepairEstimateDTO $estimate): array
    {
        $errors = [];

        try {
            $isValid = $this->validator->validateRepairEstimate(
                $estimate->damageCode,
                $estimate->componentCode,
                $estimate->locationCode,
                $estimate->repairCode
            );

            if (! $isValid) {
                $errors[] = 'Invalid repair combination according to ISO 9897.';
            }
        } catch (CedexValidationException $e) {
            $errors[] = $e->getMessage();
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }
}
