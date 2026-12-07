<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\SecurityMerchantPortalGuiExtension\Dependency\Plugin;

use Symfony\Component\Form\FormBuilderInterface;

/**
 * Use this plugin interface for expanding the Merchant Portal password reset request form with additional fields.
 */
interface MerchantPortalPasswordResetRequestFormExpanderPluginInterface
{
    /**
     * Specification:
     * - Expands the Merchant Portal password reset request form with additional fields (e.g. a CAPTCHA challenge field).
     * - Returns the form builder with the existing fields unchanged.
     * - Executed by `MerchantResetPasswordRequestForm::buildForm()` before the submit button is added.
     *
     * @api
     *
     * @param array<string, mixed> $options
     */
    public function expand(FormBuilderInterface $builder, array $options): FormBuilderInterface;
}
