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
 * A many-to-many association to entities that are not audited is read in its current state: on first use,
 * as it can hold every row of a large table. Here: the inverse side of an association whose owning side (Company) is not audited.
 */
final class ManyToManyNotAuditedInverseSideLazyLoadingTest extends BaseTestCase
{
    protected $schemaEntities = [
        Company::class,
        DocumentType::class,
    ];

    protected $auditedEntities = [
        DocumentType::class,
    ];

    public function testIsLoadedOnFirstUse(): void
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

        $entity = $this->getAuditManager()->createAuditReader($em)->find(DocumentType::class, 1, 1);
        $related = $entity->getCompanies();

        static::assertInstanceOf(AbstractLazyCollection::class, $related);
        static::assertFalse($related->isInitialized());
        static::assertSame('Company', $related->first()->getName());
    }
}
