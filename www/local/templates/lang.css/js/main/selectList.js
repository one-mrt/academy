LG.selectList = class {
    select
    fieldText
    itemsContainer
    itemList
    close
    searchResultIndex = 0

    constructor(select) {
        this.select = select
        this.initSelect()
    }

    initSelectElement() {
        this.fieldText = this.select.querySelector('.lang-select--text')
        this.itemsContainer = this.select.querySelector('.lang-select--items')
        this.itemList = this.select.querySelectorAll('.lang-select--item')
        this.close = this.select.querySelector('.lang-select--close')
    }

    closeList() {
        if(!this.itemsContainer.classList.contains('d-n')) {
            this.close.classList.add('d-n')
            this.itemsContainer.classList.add('d-n')
        }
    }

    show() {
        if(this.itemsContainer.classList.contains('d-n')) {
            this.close.classList.remove('d-n')
            this.itemsContainer.classList.remove('d-n')
        }
    }

    initClose() {
        this.close.addEventListener('click', this.closeList.bind(this))
    }

    searchItem(item) {
        let searchText = this.fieldText.value.toUpperCase()
        let text = item.querySelector('.lang-select--name')
        let currentText = text.textContent || text.innerText

        if (currentText.toUpperCase().indexOf(searchText) > -1) {
            item.classList.remove('d-n')
        } else {
            item.classList.add('d-n')
        }
    }

    search() {
        this.searchResultIndex = 0;
        this.itemList?.forEach(item => this.searchItem(item))
    }

    initFieldText() {
        this.fieldText.addEventListener('input', this.search.bind(this))
        this.fieldText.addEventListener('focusin', this.show.bind(this))
    }

    initItem(text) {
        this.fieldText.value = text.innerText
        this.closeList()
    }

    initList() {
        this.itemList?.forEach(item => {
            let type = item.querySelector('input')
            let text = item.querySelector('.lang-select--name')

            type?.addEventListener('change', this.initItem.bind(this, text))

            if(type.checked) {
                this.initItem(text)
            }
        })
    }

    initSelect() {
        this.initSelectElement()
        this.initClose()
        this.initFieldText()
        this.initList()
    }
}