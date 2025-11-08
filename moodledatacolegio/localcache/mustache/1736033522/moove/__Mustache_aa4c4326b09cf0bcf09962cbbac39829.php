<?php

class __Mustache_aa4c4326b09cf0bcf09962cbbac39829 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '<div class="above-tiles-buttons text-end';
        $value = $context->find('section_zero_show');
        if (empty($value)) {
            
            $buffer .= ' section-zero-empty';
        }
        $buffer .= '">
';
        $value = $context->find('section_zero_show');
        $buffer .= $this->section720312528437e23bd0fcaf753c265670($context, $indent, $value);
        $value = $context->find('jsnavadminallowed');
        $buffer .= $this->section21e2bc427b4e498f0fb3184e70d1102c($context, $indent, $value);
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function sectionC52e92585e0c298567c42f9c762ae7bd(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'closetopsection, format_tiles';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'closetopsection, format_tiles';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1c384c125e304912e4aa4f286246f4f2(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'close, format_tiles, {{#str}}closetopsection, format_tiles{{/str}}';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'close, format_tiles, ';
                $value = $context->find('str');
                $buffer .= $this->sectionC52e92585e0c298567c42f9c762ae7bd($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section93ea0cff72c01e5394823a89f199e7cb(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'expandtopsection, format_tiles';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'expandtopsection, format_tiles';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section3c7f89162282c2ef7fdbadc4c3b09f4b(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'expand, format_tiles';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'expand, format_tiles';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7c71b497be2eade6894cdb87acac9468(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'sort, format_tiles, {{#str}}expand, format_tiles{{/str}}';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'sort, format_tiles, ';
                $value = $context->find('str');
                $buffer .= $this->section3c7f89162282c2ef7fdbadc4c3b09f4b($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section720312528437e23bd0fcaf753c265670(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <button class="sectionbutton buttonhidesec0 open float-end ms-1" data-section="0">
            <span class="sec-zero-open-icon justify-content-center align-items-center h-100" title="{{#str}}closetopsection, format_tiles{{/str}}">
                {{#pix}}close, format_tiles, {{#str}}closetopsection, format_tiles{{/str}}{{/pix}}
            </span>
            <span class="sec-zero-closed-icon justify-content-center align-items-center h-100" title="{{#str}}expandtopsection, format_tiles{{/str}}">
                {{#pix}}sort, format_tiles, {{#str}}expand, format_tiles{{/str}}{{/pix}}
            </span>

        </button>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <button class="sectionbutton buttonhidesec0 open float-end ms-1" data-section="0">
';
                $buffer .= $indent . '            <span class="sec-zero-open-icon justify-content-center align-items-center h-100" title="';
                $value = $context->find('str');
                $buffer .= $this->sectionC52e92585e0c298567c42f9c762ae7bd($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '                ';
                $value = $context->find('pix');
                $buffer .= $this->section1c384c125e304912e4aa4f286246f4f2($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '            </span>
';
                $buffer .= $indent . '            <span class="sec-zero-closed-icon justify-content-center align-items-center h-100" title="';
                $value = $context->find('str');
                $buffer .= $this->section93ea0cff72c01e5394823a89f199e7cb($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '                ';
                $value = $context->find('pix');
                $buffer .= $this->section7c71b497be2eade6894cdb87acac9468($context, $indent, $value);
                $buffer .= '
';
                $buffer .= $indent . '            </span>
';
                $buffer .= $indent . '
';
                $buffer .= $indent . '        </button>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB71377313c722aba4ea691067a941738(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'controls, format_tiles';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'controls, format_tiles';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section49977e6089bae30b54c9b47f4b6d1384(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'jsactivate, format_tiles';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'jsactivate, format_tiles';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section13649745c396e64ae601b5b6bcdbe115(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'toggle-on, format_tiles, {{#str}}jsactivate, format_tiles{{/str}}';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'toggle-on, format_tiles, ';
                $value = $context->find('str');
                $buffer .= $this->section49977e6089bae30b54c9b47f4b6d1384($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section1c952fd17f445f1f7e330f5b5acb0c2f(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
                        {{#pix}}toggle-on, format_tiles, {{#str}}jsactivate, format_tiles{{/str}}{{/pix}}{{#str}}jsactivate, format_tiles{{/str}}
                    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '                        ';
                $value = $context->find('pix');
                $buffer .= $this->section13649745c396e64ae601b5b6bcdbe115($context, $indent, $value);
                $value = $context->find('str');
                $buffer .= $this->section49977e6089bae30b54c9b47f4b6d1384($context, $indent, $value);
                $buffer .= '
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionDcbd5a7de0f5939f43e1172ccebbbb50(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'jsdeactivate, format_tiles';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'jsdeactivate, format_tiles';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2244b011d0df3f4f778983aac195d32e(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'toggle-off, format_tiles, {{#str}}jsdeactivate, format_tiles{{/str}}';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'toggle-off, format_tiles, ';
                $value = $context->find('str');
                $buffer .= $this->sectionDcbd5a7de0f5939f43e1172ccebbbb50($context, $indent, $value);
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section21e2bc427b4e498f0fb3184e70d1102c(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        <div class="btn-group">
            <button type="button" class="sectionbutton align-top" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="{{#str}}controls, format_tiles{{/str}}">
                <span id="sec-zero-closed-icon" class="d-flex justify-content-center align-items-center h-100">
                    <i class="icon fa fa-ellipsis-h fa-fw m-0" aria-hidden="true"></i>
                </span>
            </button>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="{{{config.wwwroot}}}/course/view.php?id={{courseid}}&stopjsnav=1">
                    {{#jsnavuserenabled}}
                        {{#pix}}toggle-on, format_tiles, {{#str}}jsactivate, format_tiles{{/str}}{{/pix}}{{#str}}jsactivate, format_tiles{{/str}}
                    {{/jsnavuserenabled}}
                    {{^jsnavuserenabled}}
                        {{#pix}}toggle-off, format_tiles, {{#str}}jsdeactivate, format_tiles{{/str}}{{/pix}}{{#str}}jsdeactivate, format_tiles{{/str}}
                    {{/jsnavuserenabled}}
                </a>
            </div>
        </div>
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '        <div class="btn-group">
';
                $buffer .= $indent . '            <button type="button" class="sectionbutton align-top" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" title="';
                $value = $context->find('str');
                $buffer .= $this->sectionB71377313c722aba4ea691067a941738($context, $indent, $value);
                $buffer .= '">
';
                $buffer .= $indent . '                <span id="sec-zero-closed-icon" class="d-flex justify-content-center align-items-center h-100">
';
                $buffer .= $indent . '                    <i class="icon fa fa-ellipsis-h fa-fw m-0" aria-hidden="true"></i>
';
                $buffer .= $indent . '                </span>
';
                $buffer .= $indent . '            </button>
';
                $buffer .= $indent . '            <div class="dropdown-menu dropdown-menu-right">
';
                $buffer .= $indent . '                <a class="dropdown-item" href="';
                $value = $this->resolveValue($context->findDot('config.wwwroot'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '/course/view.php?id=';
                $value = $this->resolveValue($context->find('courseid'), $context);
                $buffer .= ($value === null ? '' : call_user_func($this->mustache->getEscape(), $value));
                $buffer .= '&stopjsnav=1">
';
                $value = $context->find('jsnavuserenabled');
                $buffer .= $this->section1c952fd17f445f1f7e330f5b5acb0c2f($context, $indent, $value);
                $value = $context->find('jsnavuserenabled');
                if (empty($value)) {
                    
                    $buffer .= $indent . '                        ';
                    $value = $context->find('pix');
                    $buffer .= $this->section2244b011d0df3f4f778983aac195d32e($context, $indent, $value);
                    $value = $context->find('str');
                    $buffer .= $this->sectionDcbd5a7de0f5939f43e1172ccebbbb50($context, $indent, $value);
                    $buffer .= '
';
                }
                $buffer .= $indent . '                </a>
';
                $buffer .= $indent . '            </div>
';
                $buffer .= $indent . '        </div>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
