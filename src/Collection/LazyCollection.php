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

namespace SimpleThings\EntityAudit\Collection;

use Doctrine\Common\Collections\AbstractLazyCollection;
use Doctrine\Common\Collections\ArrayCollection;

/**
 * A collection whose elements are loaded on first use, so that reading an audited
 * entity does not also read, recursively, every entity it is related to.
 *
 * @template TKey of array-key
 * @template T
 *
 * @extends AbstractLazyCollection<TKey, T>
 */
final class LazyCollection extends AbstractLazyCollection
{
    /**
     * @param \Closure(): ArrayCollection<TKey, T> $loader
     */
    public function __construct(private readonly \Closure $loader)
    {
    }

    protected function doInitialize(): void
    {
        $this->collection = ($this->loader)();
    }
}
