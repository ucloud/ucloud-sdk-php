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

class RespRuleAction extends Response
{
    

    /**
     * Type: 动作类型。限定枚举值：InsertRespHeader,RemoveRespHeader
     *
     * @return string|null
     */
    public function getType()
    {
        return $this->get("Type");
    }

    /**
     * Type: 动作类型。限定枚举值：InsertRespHeader,RemoveRespHeader
     *
     * @param string $type
     */
    public function setType($type)
    {
        $this->set("Type", $type);
    }

    /**
     * InsertRespHeaderConfig: 插入响应头相关配置。Type为InsertRespHeader时必填。具体结构详见 InsertHeaderConfig
     *
     * @return InsertHeaderConfigSet|null
     */
    public function getInsertRespHeaderConfig()
    {
        return new InsertHeaderConfigSet($this->get("InsertRespHeaderConfig"));
    }

    /**
     * InsertRespHeaderConfig: 插入响应头相关配置。Type为InsertRespHeader时必填。具体结构详见 InsertHeaderConfig
     *
     * @param InsertHeaderConfigSet $insertRespHeaderConfig
     */
    public function setInsertRespHeaderConfig(array $insertRespHeaderConfig)
    {
        $this->set("InsertRespHeaderConfig", $insertRespHeaderConfig->getAll());
    }

    /**
     * RemoveRespHeaderConfig: 移除响应头相关配置。Type为RemoveRespHeader时必填。具体结构详见 RemoveRespHeaderConfig
     *
     * @return RemoveRespHeaderConfig|null
     */
    public function getRemoveRespHeaderConfig()
    {
        return new RemoveRespHeaderConfig($this->get("RemoveRespHeaderConfig"));
    }

    /**
     * RemoveRespHeaderConfig: 移除响应头相关配置。Type为RemoveRespHeader时必填。具体结构详见 RemoveRespHeaderConfig
     *
     * @param RemoveRespHeaderConfig $removeRespHeaderConfig
     */
    public function setRemoveRespHeaderConfig(array $removeRespHeaderConfig)
    {
        $this->set("RemoveRespHeaderConfig", $removeRespHeaderConfig->getAll());
    }
}
