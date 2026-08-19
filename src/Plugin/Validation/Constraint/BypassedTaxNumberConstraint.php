<?php

namespace Drupal\tax_number_validation_bypass\Plugin\Validation\Constraint;

use Drupal\tax_number_validation_bypass\Validator\BypassedTaxNumberValidator;
use Symfony\Component\Validator\Constraint;

/**
 * Standalone replacement for the Commerce TaxNumber constraint.
 *
 * We deliberately do NOT extend the Commerce TaxNumber constraint class,
 * because its exact namespace differs across Drupal Commerce versions
 * (commerce_order vs. commerce_tax). Extending it would break the module
 * whenever the class is not present.
 *
 * Instead we provide a permissive constraint that accepts any options that
 * the original constraint was configured with (so it can transparently take
 * the original's place) and points at our no-op validator.
 *
 * This class is not registered via an @Constraint annotation on purpose —
 * tax_number_validation_bypass_validation_constraint_alter() repoints the
 * existing tax-number constraint plugin definition at this class.
 */
class BypassedTaxNumberConstraint extends Constraint {

  /**
   * Message property kept for BC with the original constraint's options.
   *
   * @var string
   */
  public $message = '';

  /**
   * {@inheritdoc}
   *
   * Accept and silently absorb any options the original constraint was
   * configured with (message, payload, groups, etc.) so we can transparently
   * replace it without triggering InvalidOptionsException.
   */
  public function __construct($options = NULL, ?array $groups = NULL, $payload = NULL) {
    // Swallow arbitrary options — only assign the ones we know about.
    if (is_array($options)) {
      if (isset($options['message'])) {
        $this->message = (string) $options['message'];
        unset($options['message']);
      }
      if (isset($options['groups'])) {
        $groups = $options['groups'];
        unset($options['groups']);
      }
      if (isset($options['payload'])) {
        $payload = $options['payload'];
        unset($options['payload']);
      }
      // Drop any remaining unknown options so the parent doesn't complain.
      $options = [];
    }
    parent::__construct($options, $groups, $payload);
  }

  /**
   * {@inheritdoc}
   */
  public function validatedBy() {
    return BypassedTaxNumberValidator::class;
  }

}
