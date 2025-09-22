<template>
    <div>
        <input type="hidden" :value="selectItem" id="selection" name="selection">
        <label for="list">{{title!=null?title:'Service*'}}</label>
        <div :class="classes" id="list" onselectstart="return false" >
            <button type="button" class="tree-select-single" @click="open = !open" v-if="selectedItems.length <= 1">
                <span v-if="selectedItems.length === 0">{{placeholder}}</span>
                <span v-if="selectedItems.length === 1">{{selectedItems[0]}}</span>
            </button>
            <div class="tree-select-multiple" @click="open = !open" v-else>
                <div class="tree-select-tag" v-for="item in selectedItems">
                    {{item}}
                </div>
            </div>
            <i class="tree-selec-allow" @click="open = !open"></i>
            <div class="tree-select-dropdown">
                <v-jstree :data="data" ref="tree"

                          :size="size"
                          :showCheckbox="showCheckbox"
                          :wholeRow="wholeRow"
                          :noDots="noDots"
                          :multiple="multiple"
                          :allowBatch="allowBatch"
                          :textFieldName="textFieldName"
                          :valueFieldName="valueFieldName"
                          :async="async"
                          :loadingText="loadingText"
                          @item-click="itemClick($event)"></v-jstree>
            </div>
        </div>
    </div>
</template>

<script>
    import VJstree from 'vue-jstree/src/tree.vue'

    export default {
        name: 'VTreeSelect',
        data() {
            return {
                open: false,
                selectedItems: [],
                data: null,
                value:null,
            }
        },
        props: {
            selections: [],
            title: null,
            init:null,
            placeholder: { type: String, default: 'Veuillez selectionner le service' },
            size: { type: String, validator: value => ['large', 'small'].indexOf(value) > -1 },
            showCheckbox: { type: Boolean, default: false },
            wholeRow: { type: Boolean, default: false },
            noDots: { type: Boolean, default: false },
            multiple: { type: Boolean, default: true },
            allowBatch: { type: Boolean, default: false },
            textFieldName: { type: String, default: 'text' },
            valueFieldName: { type: String, default: 'id' },
            async: { type: Function },
            loadingText: { type: String, default: 'Loading...' },
            klass: String
        },
        beforeMount(){
            this.data = this.list(this.selections);
            console.clear();
        },
        mounted(){
            if(this.init !==null){
                this.$refs.tree.handleRecursionNodeChilds(this.$refs.tree, node => {
                    if(node.model[this.valueFieldName]===this.init){
                        this.itemClick(node);
                        this.addSelectNode(node);
                        this.disableNode(node,true);
                    }
                });
            }
        },
        model: {
            prop: 'value',
                    event: 'update:value'
        },
        computed: {
            selectItem() {
                if (!this.selectedItems || this.selectedItems.length < 1) {
                    return null;
                }
                return this.value;
            },
            classes() {
                return [
                    { 'tree-select': true },
                    { 'tree-select-open': this.open },
                    { [this.klass]: !!this.klass }
                ]
            }
        },
        methods: {
            enableNode($node) {
                const self = this;
                $node.data.disabled = false;
                $node.data.selected = false;
                $node.$children.forEach(function ($child) {
                    self.enableNode($child);
                });
            },
            disableNode($node, enabled) {
                const self = this;
                if (enabled) {
                    $node.data.disabled = false;
                } else {
                    $node.data.disabled = true;
                }
                if ($node.data.selected == true && !enabled) {
                    window.node = $node;
                    var index = this.selectedItems.indexOf($node.data.text);
                    if (index > -1) {
                        this.selectedItems.splice(index, 1)
                    }
                }
                $node.data.selected = true;
                $node.$children.forEach(function ($child) {
                    self.disableNode($child);
                });
            },

            itemClick($node) {
                console.clear();
                var self = this;
                this.selectedItems = [];
                var select;
                var disable;

                if($node.model.selected) select=true;
                else select = false;
                if($node.model.disabled) disable=true;
                else disable = false;
                this.$refs.tree.handleRecursionNodeChilds(this.$refs.tree, node => {
                    node.model.selected = false;
                    node.model.disabled = false;
            });
                if(select && !disable){
                    $node.model.selected = true;
                    $node.model.disabled = false;
                    self.addSelectNode($node);
                }
                if (this.selectedItems.length === 1) {
                    this.$emit('update:value', this.selectedItems[0].text)
                } else if (this.selectedItems.length > 1) {
                    this.$emit('update:value', this.selectedItems.map(item => {
                                return item.text;
                })
                );
                } else {
                    this.$emit('update:value', null)
                }
                if ($node.data.selected == false) {
                    this.enableNode($node)
                } else {
                    this.disableNode($node, true);
                }
    //        self.updateValue();
            },
            addSelectNode(node) {
                this.resetValue();
                this.selectedItems.push(node.model[this.textFieldName]);
                if(this.selectedItems.length > 1){
                    this.selectedItems.shift();
                }
                this.value = node.model[this.valueFieldName];
            },
            updateValue(val) {
                var self = this;
                var isBreak = false;
                this.resetValue();
                this.$refs.tree.handleRecursionNodeChilds(this.$refs.tree, node => {
                    if (this.multiple) {
                    if (val.indexOf(node.model[self.valueFieldName]) !== -1) {
                        self.addSelectNode(node)
                        node.model.selected = true
                    } else {
                        node.model.selected = false
                    }
                } else {
                    if (isBreak === false) {
                        if (node.model[self.valueFieldName] === val) {
                            isBreak = true;
                            self.addSelectNode(node)
                            node.model.selected = true
                        } else {
                            node.model.selected = false
                        }
                    }
                }
            })
            },
            resetValue() {
                this.$emit('update:value', null);
            },
            list(feuilles){
                var profond = [];
                feuilles.forEach(feuille =>{
                    profond.push({
                    'text':feuille.name,
                    'id':feuille.id,
                    'children':this.list(feuille.children)
                });
            });
                return profond;
            }
        },
        components: {
            VJstree
        },
    }
</script>
<style lang="less">
    .tree-select {
        width: 100%;
        height: auto;
        line-height: 1.42857;
        color: #555;
        border: 1px solid #c2cad8;
        background-color: #fff;
        display: inline-block;
        outline: 0 !important;
        box-shadow: none !important;
        position: relative;
        vertical-align: middle;
    > .tree-select-single {
          width: 100%;
          line-height: 1.44;
          padding-right: 25px;
          text-align: left;
          margin-bottom: 0;
          vertical-align: middle;
          touch-action: manipulation;
          cursor: pointer;
          border: none;
          background-color: #fff;
          white-space: nowrap;
          padding: 6px 12px;
          font-size: 14px;
          outline: 0 !important;
    &:hover {
         transition: all .3s;
         background-color: #e1e5ec;
     }
    }
    > .tree-select-multiple {
          max-width: 100%;
          line-height: 24px;
          padding: 4px 32px 2px 6px;
          vertical-align: middle;
          cursor: pointer;
    > .tree-select-tag {
          display: inline-block;
          background-color: #36c6d3;
          margin-right: 2px;
          margin-bottom: 2px;
          color: white;
          text-shadow: none !important;
          font-size: 14px;
          font-weight: 300;
          padding: 0px 6px;
      }
    }
    > .tree-select-dropdown {
          cursor: pointer;
          position: absolute;
          width: 100%;
          max-height: 0px;
          overflow: auto;
          min-height: 0px;
          z-index: 1000 !important;
          background-color: #fff;
          border: 1px solid #eee;
          border-top: 0px;
          border-bottom: 0px;
          margin: 1px 0px 0px -1px;
          transition: all .3s ease-in-out;
    > .tree {
          margin: 8px;
      }
    }
    > .tree-selec-allow {
          cursor: pointer;
          width: 0px;
          height: 0px;
          border-width: 6px;
          border-style: solid;
          border-color: #555 transparent transparent;
          font-size: 0;
          line-height: 0;
          position: absolute;
          top: 10px;
          right: 10px;
          transition: all .3s;
          transform: rotate(90deg);
      }
    &.tree-select-open {
    > .tree-selec-allow {
          transform: rotate(0deg);
          top: 12px;
          right: 8px;
      }
    > .tree-select-dropdown {
          border-bottom: 1px solid #eee;
          margin: 1px -1px 0px -1px;
          max-height: 400px;
      }
    }
    }
</style>
