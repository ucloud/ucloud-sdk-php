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

class RespRuleCondition extends Response
{
    

    /**
     * Type: 匹配条件类型。限定枚举值：RespHeader,RespCode
     *
     * @return string|null
     */
    public function getType()
    {
        return $this->get("Type");
    }

    /**
     * Type: 匹配条件类型。限定枚举值：RespHeader,RespCode
     *
     * @param string $type
     */
    public function setType($type)
    {
        $this->set("Type", $type);
    }

    /**
     * RespHeaderConfig: 响应头相关配置。Type为RespHeader时必填。具体结构详见 RespHeaderConfig
     *
     * @return HeaderConfig|null
     */
    public function getRespHeaderConfig()
    {
        return new HeaderConfig($this->get("RespHeaderConfig"));
    }

    /**
     * RespHeaderConfig: 响应头相关配置。Type为RespHeader时必填。具体结构详见 RespHeaderConfig
     *
     * @param HeaderConfig $respHeaderConfig
     */
    public function setRespHeaderConfig(array $respHeaderConfig)
    {
        $this->set("RespHeaderConfig", $respHeaderConfig->getAll());
    }

    /**
     * RespCodeConfig: 响应码相关配置。Type为RespCode时必填。具体结构详见 RespCodeConfig
     *
     * @return RespCodeConfig|null
     */
    public function getRespCodeConfig()
    {
        return new RespCodeConfig($this->get("RespCodeConfig"));
    }

    /**
     * RespCodeConfig: 响应码相关配置。Type为RespCode时必填。具体结构详见 RespCodeConfig
     *
     * @param RespCodeConfig $respCodeConfig
     */
    public function setRespCodeConfig(array $respCodeConfig)
    {
        $this->set("RespCodeConfig", $respCodeConfig->getAll());
    }
}
