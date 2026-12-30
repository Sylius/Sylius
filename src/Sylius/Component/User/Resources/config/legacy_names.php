<?php

/*
 * This file is part of the Sylius package.
 *
 * (c) Sylius Sp. z o.o.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

/** The new names of the classes, indexed by the former ones that are kept until Sylius 3.0 */
return [
    'Sylius\Bundle\UserBundle\Authentication\AuthenticationFailureHandler' => 'Sylius\User\Symfony\Authentication\AuthenticationFailureHandler',
    'Sylius\Bundle\UserBundle\Authentication\AuthenticationSuccessHandler' => 'Sylius\User\Symfony\Authentication\AuthenticationSuccessHandler',
    'Sylius\Bundle\UserBundle\Console\Command\AbstractRoleCommand' => 'Sylius\User\Symfony\Console\Command\AbstractRoleCommand',
    'Sylius\Bundle\UserBundle\Console\Command\DemoteUserCommand' => 'Sylius\User\Symfony\Console\Command\DemoteUserCommand',
    'Sylius\Bundle\UserBundle\Console\Command\PromoteUserCommand' => 'Sylius\User\Symfony\Console\Command\PromoteUserCommand',
    'Sylius\Bundle\UserBundle\Controller\SecurityController' => 'Sylius\User\Symfony\Controller\SecurityController',
    'Sylius\Bundle\UserBundle\Controller\UserController' => 'Sylius\User\Symfony\Controller\UserController',
    'Sylius\Bundle\UserBundle\DependencyInjection\Configuration' => 'Sylius\User\Symfony\DependencyInjection\Configuration',
    'Sylius\Bundle\UserBundle\DependencyInjection\SyliusUserExtension' => 'Sylius\User\Symfony\DependencyInjection\SyliusUserExtension',
    'Sylius\Bundle\UserBundle\Doctrine\ORM\UserRepository' => 'Sylius\User\Doctrine\ORM\UserRepository',
    'Sylius\Bundle\UserBundle\EventListener\MailerListener' => 'Sylius\User\Symfony\EventListener\MailerListener',
    'Sylius\Bundle\UserBundle\EventListener\PasswordUpdaterListener' => 'Sylius\User\Symfony\EventListener\PasswordUpdaterListener',
    'Sylius\Bundle\UserBundle\EventListener\UserDeleteListener' => 'Sylius\User\Symfony\EventListener\UserDeleteListener',
    'Sylius\Bundle\UserBundle\EventListener\UserLastLoginSubscriber' => 'Sylius\User\Symfony\EventListener\UserLastLoginSubscriber',
    'Sylius\Bundle\UserBundle\EventListener\UserReloaderListener' => 'Sylius\User\Symfony\EventListener\UserReloaderListener',
    'Sylius\Bundle\UserBundle\Event\UserEvent' => 'Sylius\User\Symfony\Event\UserEvent',
    'Sylius\Bundle\UserBundle\Exception\UserNotFoundException' => 'Sylius\User\Exception\UserNotFoundException',
    'Sylius\Bundle\UserBundle\Form\Model\ChangePassword' => 'Sylius\User\Symfony\Form\Model\ChangePassword',
    'Sylius\Bundle\UserBundle\Form\Model\PasswordReset' => 'Sylius\User\Symfony\Form\Model\PasswordReset',
    'Sylius\Bundle\UserBundle\Form\Model\PasswordResetRequest' => 'Sylius\User\Symfony\Form\Model\PasswordResetRequest',
    'Sylius\Bundle\UserBundle\Form\Type\UserChangePasswordType' => 'Sylius\User\Symfony\Form\Type\UserChangePasswordType',
    'Sylius\Bundle\UserBundle\Form\Type\UserLoginType' => 'Sylius\User\Symfony\Form\Type\UserLoginType',
    'Sylius\Bundle\UserBundle\Form\Type\UserRequestPasswordResetType' => 'Sylius\User\Symfony\Form\Type\UserRequestPasswordResetType',
    'Sylius\Bundle\UserBundle\Form\Type\UserResetPasswordType' => 'Sylius\User\Symfony\Form\Type\UserResetPasswordType',
    'Sylius\Bundle\UserBundle\Form\Type\UserType' => 'Sylius\User\Symfony\Form\Type\UserType',
    'Sylius\Bundle\UserBundle\Form\UserVerifiedAtToBooleanTransformer' => 'Sylius\User\Symfony\Form\UserVerifiedAtToBooleanTransformer',
    'Sylius\Bundle\UserBundle\Mailer\Emails' => 'Sylius\User\Mailer\Emails',
    'Sylius\Bundle\UserBundle\Provider\AbstractUserProvider' => 'Sylius\User\Symfony\Provider\AbstractUserProvider',
    'Sylius\Bundle\UserBundle\Provider\EmailProvider' => 'Sylius\User\Symfony\Provider\EmailProvider',
    'Sylius\Bundle\UserBundle\Provider\UserProviderInterface' => 'Sylius\User\Symfony\Provider\UserProviderInterface',
    'Sylius\Bundle\UserBundle\Provider\UsernameOrEmailProvider' => 'Sylius\User\Symfony\Provider\UsernameOrEmailProvider',
    'Sylius\Bundle\UserBundle\Provider\UsernameProvider' => 'Sylius\User\Symfony\Provider\UsernameProvider',
    'Sylius\Bundle\UserBundle\Reloader\UserReloader' => 'Sylius\User\Reloader\UserReloader',
    'Sylius\Bundle\UserBundle\Reloader\UserReloaderInterface' => 'Sylius\User\Reloader\UserReloaderInterface',
    'Sylius\Bundle\UserBundle\SyliusUserBundle' => 'Sylius\User\Symfony\SyliusUserBundle',
    'Sylius\Bundle\UserBundle\UserEvents' => 'Sylius\User\UserEvents',
    'Sylius\Component\User\Canonicalizer\Canonicalizer' => 'Sylius\User\Canonicalizer\Canonicalizer',
    'Sylius\Component\User\Canonicalizer\CanonicalizerInterface' => 'Sylius\User\Canonicalizer\CanonicalizerInterface',
    'Sylius\Component\User\Model\CredentialsHolderInterface' => 'Sylius\User\Model\CredentialsHolderInterface',
    'Sylius\Component\User\Model\User' => 'Sylius\User\Model\User',
    'Sylius\Component\User\Model\UserAwareInterface' => 'Sylius\User\Model\UserAwareInterface',
    'Sylius\Component\User\Model\UserInterface' => 'Sylius\User\Model\UserInterface',
    'Sylius\Component\User\Model\UserOAuth' => 'Sylius\User\Model\UserOAuth',
    'Sylius\Component\User\Model\UserOAuthInterface' => 'Sylius\User\Model\UserOAuthInterface',
    'Sylius\Component\User\Repository\UserRepositoryInterface' => 'Sylius\User\Repository\UserRepositoryInterface',
    'Sylius\Component\User\Security\Checker\EnabledUserChecker' => 'Sylius\User\Security\Checker\EnabledUserChecker',
    'Sylius\Component\User\Security\Checker\TokenUniquenessChecker' => 'Sylius\User\Security\Checker\TokenUniquenessChecker',
    'Sylius\Component\User\Security\Checker\UniquenessCheckerInterface' => 'Sylius\User\Security\Checker\UniquenessCheckerInterface',
    'Sylius\Component\User\Security\Generator\GeneratorInterface' => 'Sylius\User\Security\Generator\GeneratorInterface',
    'Sylius\Component\User\Security\Generator\UniqueTokenGenerator' => 'Sylius\User\Security\Generator\UniqueTokenGenerator',
    'Sylius\Component\User\Security\PasswordUpdater' => 'Sylius\User\Security\PasswordUpdater',
    'Sylius\Component\User\Security\PasswordUpdaterInterface' => 'Sylius\User\Security\PasswordUpdaterInterface',
];
