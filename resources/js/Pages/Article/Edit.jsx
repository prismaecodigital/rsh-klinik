import React from 'react';
import DashboardLayout from '@/Layouts/DashboardLayout';
import Breadcrumb from '@/Components/Breadcrumb/Breadcrumb';
import ArticleForm from './Partials/ArticleForm';

function ArticleEdit({ articleData, categories, tags, faqs }) {
  const article = articleData?.data ?? articleData;

  return (
    <>
      <Breadcrumb
        title="Edit article"
        pageName={article.title?.en ?? 'Edit'}
        prevPage={[{ text: 'Articles', link: route('cms.articles.index') }]}
      />

      <div className="content-box">
        <ArticleForm mode="edit" article={article} categories={categories} tags={tags} faqs={faqs} />
      </div>
    </>
  );
}

ArticleEdit.layout = (page) => <DashboardLayout title="Edit article" children={page} />;

export default ArticleEdit;

