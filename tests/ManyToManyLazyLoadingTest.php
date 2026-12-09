<?php

declare(strict_types=1);

/*
 * This file is part of the Sonata Project package.
 *
 * (c) Thomas Rabaix <thomas.rabaix@sonata-project.org>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Sonata\EntityAuditBundle\Tests;

use Doctrine\Common\Collections\AbstractLazyCollection;
use Sonata\EntityAuditBundle\Tests\Fixtures\Relation\Company;
use Sonata\EntityAuditBundle\Tests\Fixtures\Relation\DocumentType;

/**
 * Resolving a many-to-many association of an audited entity reads the related entities at the revision,
 * and theirs in turn: done eagerly, reading one entity reads everything reachable from it.
 */
final class ManyToManyLazyLoadingTest extends BaseTestCase
{
    protected $schemaEntities = [
        Company::class,
        DocumentType::class,
    ];

    protected $auditedEntities = [
        Company::class,
        DocumentType::class,
    ];

    public function testOwningSideIsLoadedOnFirstUse(): void
    {
        $this->persistCompanyWithType();

        $company = $this->getAuditManager()->createAuditReader($this->getEntityManager())->find(Company::class, 1, 1);
        $types = $company->getDocumentTypes();

        static::assertInstanceOf(AbstractLazyCollection::class, $types);
        static::assertFalse($types->isInitialized());
        static::assertSame('Type', $types->first()->getName());
    }

    public function testInverseSideIsLoadedOnFirstUse(): void
    {
        $this->persistCompanyWithType();

        $type = $this->getAuditManager()->createAuditReader($this->getEntityManager())->find(DocumentType::class, 1, 1);
        $companies = $type->getCompanies();

        static::assertInstanceOf(AbstractLazyCollection::class, $companies);
        static::assertFalse($companies->isInitialized());
        static::assertSame('Company', $companies->first()->getName());
    }

    private function persistCompanyWithType(): void
    {
        $company = new Company();
        $company->setName('Company');
        $type = new DocumentType();
        $type->setName('Type');
        $company->addDocumentType($type);

        $em = $this->getEntityManager();
        $em->persist($company);
        $em->persist($type);
        $em->flush();
        $em->clear();
    }
}
