import {
    ClassicEditor,
    Essentials,
    Autoformat,
    TextTransformation,
    Bold,
    Italic,
    Underline,
    Strikethrough,
    Subscript,
    Superscript,
    Code,
    RemoveFormat,
    FindAndReplace,
    Font,
    Heading,
    Highlight,
    HorizontalLine,
    SpecialCharacters,
    SpecialCharactersEssentials,
    TextPartLanguage,
    Image,
    ImageCaption,
    ImageResize,
    ImageResizeEditing,
    ImageResizeHandles,
    ImageStyle,
    ImageToolbar,
    ImageUpload,
    LinkImage,
    ImageInsert,
    MediaEmbed,
    List,
    ListProperties,
    TodoList,
    AdjacentListsSupport,
    Table,
    TableCellProperties,
    TableProperties,
    TableToolbar,
    TableColumnResize,
    TableCaption,
    BlockQuote,
    Indent,
    IndentBlock,
    Alignment,
    PageBreak,
    ShowBlocks,
    Style,
    HtmlEmbed,
    GeneralHtmlSupport,
    PasteFromMarkdownExperimental,
    Clipboard,
    StandardEditingMode,
    SourceEditing,
    SelectAll,
    Undo,
    DecoupledEditor
} from 'ckeditor5';

export function initEditor(selector, uploadUrl) {
    window.editors = window.editors || {};
    ClassicEditor
        .create(document.querySelector(selector), {
            plugins: [
                Essentials, Autoformat, TextTransformation, Bold, Italic, Underline, Strikethrough, Subscript, Superscript, Code, RemoveFormat,
                FindAndReplace, Font, Heading, Highlight, HorizontalLine, SpecialCharacters, SpecialCharactersEssentials, TextPartLanguage,
                Image, ImageCaption, ImageResize, ImageResizeEditing, ImageResizeHandles, ImageStyle, ImageToolbar, ImageUpload, LinkImage, ImageInsert, MediaEmbed,
                List, ListProperties, TodoList, AdjacentListsSupport,
                Table, TableCellProperties, TableProperties, TableToolbar, TableColumnResize, TableCaption,
                BlockQuote, Indent, IndentBlock, Alignment, PageBreak, ShowBlocks, Style, HtmlEmbed, GeneralHtmlSupport, PasteFromMarkdownExperimental, Clipboard, StandardEditingMode,
                SourceEditing, SelectAll, Undo, DecoupledEditor
            ],
            toolbar: [
                'undo', 'redo', '|', 'bold', 'italic', 'underline', 'strikethrough', '|',
                'subscript', 'superscript', 'removeFormat', '|',
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', '|',
                'heading', 'highlight', '|',
                'link', 'blockquote', 'horizontalLine', '|',
                'bulletedList', 'numberedList', 'todoList', '|',
                'imageUpload', 'insertImage', 'mediaEmbed', '|',
                'imageStyle:inline', 'imageStyle:block','imageStyle:side', 'toggleImageCaption', '|',
                'insertTable', 'tableColumn', 'tableRow', 'mergeTableCells', '|',
                'alignment:left', 'alignment:right', 'alignment:center', 'alignment:justify', '|',
                'findAndReplace', 'selectAll', 'sourceEditing', 'showBlocks', '|',
                'pageBreak', 'htmlEmbed', '|',
                'specialCharacters'
            ],
            image: {
                toolbar: [
                    'linkImage',
                    'imageStyle:inline',
                    'imageStyle:block',
                    'imageStyle:side', '|',
                    'toggleImageCaption',
                    'imageTextAlternative', '|',
                    'resizeImage:50',
                    'resizeImage:75',
                    'resizeImage:original',
                    'resizeImage:custom',
                ],
                styles: ['inline', 'block', 'side'],
                resizeOptions: [
                    {
                        name: 'resizeImage:original',
                        value: null,
                        icon: 'original'
                    },
                    {
                        name: 'resizeImage:custom',
                        value: 'custom',
                        icon: 'custom'
                    },
                    {
                        name: 'resizeImage:50',
                        value: '50',
                        icon: 'medium'
                    },
                    {
                        name: 'resizeImage:75',
                        value: '75',
                        icon: 'large'
                    }
                ],
                upload: {
                    types: ['png', 'jpeg', 'jpg', 'gif']
                }
            },
            table: {
                contentToolbar: [
                    'tableColumn', 'tableRow', 'mergeTableCells', '|',
                    'tableProperties', 'tableCellProperties'
                ]
            },
            htmlSupport: {
                allow: [{
                    name: /.*/,
                    attributes: true,
                    classes: true,
                    styles: true
                }]
            }
        })
        .then(editor => {
            window.editors[selector] = editor;
            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                return new MyUploadAdapter(loader, uploadUrl);
            };
        })
        .catch(error => {
            console.error(error);
        });
}

class MyUploadAdapter {
    constructor(loader, uploadUrl) {
        this.loader = loader;
        this.uploadUrl = uploadUrl;
    }

    upload() {
        return this.loader.file
            .then(file => new Promise((resolve, reject) => {
                const data = new FormData();
                data.set('upload', file);
                data.set('_token', $("input[name=_token]").val());

                let inputToken = $("input[name=_token]");

                $.ajax({
                    url: this.uploadUrl,
                    type: 'POST',
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        inputToken.val(response.token);
                        if (response.url) {
                            resolve({
                                default: response.url
                            });
                        } else {
                            reject('Gagal mengupload gambar');
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        let upload = jqXHR.responseJSON.errors.upload ?? null;

                        reject( upload || textStatus || errorThrown);
                    }
                });
            }));
    }

    abort() {
        console.log('Upload dibatalkan');
    }
}
