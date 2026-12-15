<?php
/**
 * Copyright 2026 UCloud Technology Co., Ltd.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *  http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace UCloud\ULB\Models;

use UCloud\Core\Response\Response;

class HostUnit extends Response
{
    

    /**
     * Value:
     *
     * @return string|null
     */
    public function getValue()
    {
        return $this->get("Value");
    }

    /**
     * Value:
     *
     * @param string $value
     */
    public function setValue($value)
    {
        $this->set("Value", $value);
    }

    /**
     * ValueMatchMode: 仅支持Regular/Wildcard
     *
     * @return string|null
     */
    public function getValueMatchMode()
    {
        return $this->get("ValueMatchMode");
    }

    /**
     * ValueMatchMode: 仅支持Regular/Wildcard
     *
     * @param string $valueMatchMode
     */
    public function setValueMatchMode($valueMatchMode)
    {
        $this->set("ValueMatchMode", $valueMatchMode);
    }
}
