<?php

namespace Drupal\tax_number_validation_bypass\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

/**
 * No-op validator for the (repointed) Commerce TaxNumber constraint.
 *
 * Accepts any value — including any string, empty string, or NULL — without
 * raising a violation. This effectively bypasses country-specific VAT format
 * checks (e.g. "HU12345678", "DE123456789") while leaving the Commerce Tax
 * Number field and widget unchanged.
 *
 * The field's own required/optional behaviour is unaffected: whether the
 * value may be empty is controlled by the field configuration (required flag),
 * not by this constraint.
 */
class BypassedTaxNumberValidator extends ConstraintValidator {

  /**
   * {@inheritdoc}
   */
  public function validate($value, Constraint $constraint) {
    // Intentionally empty: accept any tax number value.
  }

}
